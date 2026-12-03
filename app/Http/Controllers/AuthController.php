<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\District;
use App\Models\Kyc;
use App\Models\Repurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\PinRequest;
use App\Models\Epin;
use App\Models\Income;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\PlanConfig;
use App\Services\TeamTreeService;

class AuthController extends Controller
{
    public function __construct(private TeamTreeService $teamTree)
    {
    }

    // Check if current user is admin
    public function isAdmin()
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    // Check if current user is member
    public function isMember()
    {
        return Auth::check() && Auth::user()->role === 'member';
    }

    public function index()
    {
        return view('auth.login');
    }

    // public function showRegisterForm()
    // {
    //     return view('auth.register');
    // }



    public function showRegisterForm(Request $request)
{
    $ref = $request->query('ref'); // URL se ?ref=HT1234567 pakda

    $sponsor = null;
    if ($ref) {
        $sponsor = User::where('memberId', $ref)->first();
    }

    $districts = Schema::hasTable('districts')
        ? District::where('status', 'active')->orderBy('name')->get()
        : collect();
    $packages = PlanConfig::activePackages();

    return view('auth.register', compact('ref', 'sponsor', 'districts', 'packages'));
}




    // public function storeRegistration(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|string|min:6',
    //         'sponsorId' => 'required|string',
    //         'country' => 'nullable|string',
    //         'phone' => 'nullable|string',
    //         'upi' => 'nullable|string',
    //         'package' => 'required|numeric',
    //     ]);

    //     // ✅ Step 1: Check Sponsor ID
    //     $sponsor = User::where('memberId', $request->sponsorId)->first();
    //     if (!$sponsor) {
    //         return back()->with('error', 'Sponsor ID not found.')->withInput();
    //     }

    //     $memberId = $this->generateUniqueMemberId();

    //     $position = $this->findAvailableBinaryPosition($sponsor->memberId);

    //     // ✅ Raw password ko yaha store kar lo
    //     $rawPassword = $request->password;

    //     $user = User::create([
    //         'name'             => $request->name,
    //         'email'            => $request->email,
    //         'password'         => Hash::make($request->password),
    //         'backup_password' => $request->password,
    //         'SponsorId'        => $sponsor->memberId,
    //         'SponsorIdname'    => $sponsor->name,
    //         'country'          => $request->country,
    //         'phone'            => $request->phone,
    //         'upi'              => $request->upi,
    //         'memberId'         => $memberId,
    //         'upline'           => $position['upline'],
    //         'side'             => $position['side'],
    //         'status'           => 'inactive', // default
    //         'package'          => $request->package,
    //     ]);

    //     // ✅ Step 7: Package-wise reward
    //     $rewardAmount = match ((int) $request->package) {
    //         599   => 150,
    //         1499  => 300,
    //         2999  => 500,
    //         default => 0,
    //     };

    //     // ✅ Step 8: Sponsor reward in Wallet + log in Income
    //     if ($rewardAmount > 0) {
    //         $sponsorWallet = Wallet::firstOrCreate(
    //             ['user_id' => $sponsor->id],
    //             ['balance' => 0]
    //         );

    //         $sponsorWallet->increment('balance', $rewardAmount);
    //         $updatedBalance = $sponsorWallet->balance;

    //         // ✅ Income table entry
    //         Income::create([
    //             'user_id'       => $sponsor->id,
    //             'cr'            => $rewardAmount ?? 0.0,
    //             'dr'            => 0,
    //             'total_amount'  => $updatedBalance,
    //             'work'          => 'referral_income',
    //             'remark'        => 'Referral reward from ' . $user->name . ' (' . $user->memberId . ')',
    //             'status'        => 1,
    //         ]);
    //     }

    //     // ✅ Redirect with popup data
    //     return redirect()->route('login.index')->with([
    //         'registration_popup'   => true,
    //         'registered_name'      => $user->name,
    //         'registered_memberId'  => $user->memberId,
    //         'registered_password'  => $rawPassword, // ab yaha value milegi
    //     ]);
    // }






    public function storeRegistration(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'sponsorId' => 'required|string',
        'country' => ['required', 'string', 'max:100', Rule::exists('districts', 'name')->where('status', 'active')],
        'phone' => 'nullable|string',
        'upi' => 'nullable|string',
        'package' => ['required', 'numeric', Rule::in(PlanConfig::packageAmounts(true))],
        'category_name' => 'required|string|in:EDUCATION,BUSINESS',
        'sub_category' => 'required|string',
        'epin' => 'required|string|min:8',
    ]);

    $allowedSubCategories = [
        'EDUCATION' => ['SPOKEN CLASS', 'COMPETITIVE CLASS', 'ONLINE SET', 'OTHER'],
        'BUSINESS' => ['HEALTH CARE', 'PERSONAL CARE', 'FMCG', 'OTHER'],
    ];

    if (!in_array($request->sub_category, $allowedSubCategories[$request->category_name] ?? [], true)) {
        return back()->with('error', 'Invalid sub category selected.')->withInput();
    }

    $introducer = User::where('memberId', $request->sponsorId)->first();
    if (!$introducer) {
        return back()->with('error', 'Sponsor ID not found.')->withInput();
    }

    $epinData = Epin::where('epin_number', $request->epin)->first();
    if (!$epinData || $epinData->status !== 'un-used') {
        return back()->with('error', 'Invalid or already used E-PIN.')->withInput();
    }

    $placementMemberId = $this->teamTree->findPlacementSponsor($introducer->memberId) ?? $introducer->memberId;
    $placementSponsor = User::where('memberId', $placementMemberId)->first() ?? $introducer;

    $memberId = $this->generateUniqueMemberId();
    $position = $this->findAvailableBinaryPosition($placementSponsor->memberId);

    $rawPassword = $request->password;

    $user = User::create([
        'name'             => $request->name,
        'email'            => $request->email,
        'password'         => Hash::make($request->password),
        'backup_password'  => $request->password,
        'IntroducerId'     => $introducer->memberId,
        'SponsorId'        => $placementSponsor->memberId,
        'SponsorIdname'    => $placementSponsor->name,
        'country'          => $request->country,
        'phone'            => $request->phone,
        'upi'              => $request->upi,
        'memberId'         => $memberId,
        'upline'           => $position['upline'],
        'side'             => $position['side'],
        'status'           => 'inactive', // default
        'package'          => $request->package,
        'category_name'    => $request->category_name . ' - ' . $request->sub_category,

    ]);

    $epinData->update([
        'status' => 'used',
        'used_member_details' => $memberId . ' - ' . $request->name,
        'date_of_use' => now(),
        'memberId' => $memberId,
    ]);

    $this->teamTree->incrementBinaryLegCount($user);

    // ✅ Reward amount calculate karo (sirf decide karna hai, wallet update nahi)
    $rewardAmount = PlanConfig::referralAmountForPackage((int) $request->package);

    // ✅ Reward ko temporarily user object ke sath attach kar do (future use ke liye)
    $user->reward_amount = $rewardAmount;

    return redirect()->route('login.index')->with([
        'registration_popup'   => true,
        'registered_name'      => $user->name,
        'registered_memberId'  => $user->memberId,
        'registered_password'  => $rawPassword,
    ]);
}



// private function updateSponsorWallet(User $sponsor, User $user, int $rewardAmount)
// {
//     if ($rewardAmount <= 0) {
//         return;
//     }

//     // ✅ Sponsor wallet update
//     $sponsorWallet = Wallet::firstOrCreate(
//         ['user_id' => $sponsor->id],
//         ['balance' => 0]
//     );

//     $sponsorWallet->increment('balance', $rewardAmount);
//     $updatedBalance = $sponsorWallet->balance;

//     // ✅ Income log
//     Income::create([
//         'user_id'       => $sponsor->id,
//         'cr'            => $rewardAmount,
//         'dr'            => 0,
//         'total_amount'  => $updatedBalance,
//         'work'          => 'referral_income',
//         'remark'        => 'Referral reward from ' . $user->name . ' (' . $user->memberId . ')',
//         'status'        => 1,
//     ]);
// }



// public function activateMember($memberId)
// {
//     $user = User::where('memberId', $memberId)->firstOrFail();

//     if ($user->status === 'active') {
//         return back()->with('info', 'Member is already active.');
//     }

//     // ✅ Activate member
//     $user->update(['status' => 'active']);

//     // ✅ Reward calculation registration me already ho gaya tha
//     $rewardAmount = match ((int) $user->package) {
//         599   => 150,
//         1499  => 300,
//         2999  => 500,
//         default => 0,
//     };

//     // ✅ Sponsor wallet update via helper method
//     $sponsor = User::where('memberId', $user->SponsorId)->first();
//     if ($sponsor && $rewardAmount > 0) {
//         $this->updateSponsorWallet($sponsor, $user, $rewardAmount);
//     }

//     return back()->with('success', 'Member activated and sponsor reward added.');
// }












    private function findAvailableBinaryPosition($sponsorMemberId)
    {
        $queue = [$sponsorMemberId];

        while (!empty($queue)) {
            $currentUpline = array_shift($queue);

            // ✅ Check Left Side
            $left = User::where('upline', $currentUpline)->where('side', 'L')->first();
            if (!$left) {
                return [
                    'upline' => $currentUpline,
                    'side' => 'L'
                ];
            }

            // ✅ Check Right Side
            $right = User::where('upline', $currentUpline)->where('side', 'R')->first();
            if (!$right) {
                return [
                    'upline' => $currentUpline,
                    'side' => 'R'
                ];
            }

            // ✅ Agar dono side fill ho gaya to deeper level me jao
            if ($left) $queue[] = $left->memberId;
            if ($right) $queue[] = $right->memberId;
        }

        // Fallback
        return [
            'upline' => $sponsorMemberId,
            'side' => 'L'
        ];
    }

    private function generateUniqueMemberId()
    {
        do {
            $memberId = 'HT' . mt_rand(100000, 9999999);
        } while (User::where('memberId', $memberId)->exists());

        return $memberId;
    }

    // public function login(Request $request)
    // {
    //     // ✅ Validate input
    //     $request->validate([
    //         'memberId' => 'required',
    //         'password' => 'required|string',
    //     ]);

    //     // ✅ Check if user exists with this Member ID
    //     $user = User::where('memberId', $request->memberId)->first();

    //     if (!$user) {
    //         return redirect()->back()->withErrors(['error' => 'Invalid Member ID'])->withInput();
    //     }

    //     // ✅ Check if account is active
    //     if ($user->status !== 'active') {
    //         return redirect()->back()->withErrors(['error' => 'Your account is currently inactive. Please contact the Admin.'])->withInput();
    //     }

    //     // ✅ Attempt login (only if active)
    //     if (Auth::attempt([
    //         'memberId' => $request->memberId,
    //         'password' => $request->password,
    //     ], $request->filled('remember'))) {
    //         return redirect()->intended('dashboard')->with('success', 'Login successful!');
    //     }

    //     // ✅ If password is incorrect
    //     return redirect()->back()->withErrors(['error' => 'Invalid credentials'])->withInput();
    // }
    
    
    public function login(Request $request)
{
    // ✅ Validate input
    $request->validate([
        'memberId' => 'required',
        'password' => 'required|string',
    ]);

    $user = User::where('memberId', $request->memberId)->first();

    if (!$user) {
        return redirect()->back()->withErrors(['error' => 'Invalid Member ID'])->withInput();
    }

    if (Auth::attempt([
        'memberId' => $request->memberId,
        'password' => $request->password,
    ], $request->filled('remember'))) {
        if ($user->status !== 'active' && $user->role !== 'admin') {
            return redirect()->route('payment.form')->with('error', 'Your account is inactive. Submit payment to activate.');
        }

        return redirect()->intended('dashboard')->with('success', 'Login successful!');
    }

    // ✅ If password is incorrect
    return redirect()->back()->withErrors(['error' => 'Invalid credentials'])->withInput();
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.index')->with('success', 'You have been logged out!');
    }

    public function dashboard()
    {
        $user = Auth::user();

        // ✅ Admin dashboard logic
        if ($user->role === 'admin') {
            $totalMembers = User::where('role', 'member')->count();
            $activeMembers = User::where('role', 'member')->where('status', 'active')->count();
            $inactiveMembers = User::where('role', 'member')->where('status', 'inactive')->count();
            $totalBranches = Branch::count();
            $pendingKyc = User::pendingKyc()->count();
            $pendingRequests = PinRequest::where('status', 'pending')->count();
            $pendingIncomeRequests = WalletTransaction::where('status', 'pending')->count();

            $trend = function (?string $status = null): float {
                $currentQuery = User::where('role', 'member')->where('created_at', '>=', now()->startOfMonth());
                $previousQuery = User::where('role', 'member')->whereBetween('created_at', [
                    now()->subMonth()->startOfMonth(),
                    now()->subMonth()->endOfMonth(),
                ]);
                if ($status) {
                    $currentQuery->where('status', $status);
                    $previousQuery->where('status', $status);
                }
                $current = $currentQuery->count();
                $previous = $previousQuery->count();
                if ($previous === 0) {
                    return $current > 0 ? 100 : 0;
                }

                return round((($current - $previous) / $previous) * 100, 1);
            };

            $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $monthlyNew = [];
            $monthlyActive = [];
            for ($month = 1; $month <= 12; $month++) {
                $monthlyNew[] = User::where('role', 'member')->whereYear('created_at', now()->year)->whereMonth('created_at', $month)->count();
                $monthlyActive[] = User::where('role', 'member')->where('status', 'active')->whereYear('created_at', now()->year)->whereMonth('created_at', $month)->count();
            }
            $quarterlyNew = [];
            $quarterlyActive = [];
            foreach (array_chunk($monthlyNew, 3) as $chunk) {
                $quarterlyNew[] = array_sum($chunk);
            }
            foreach (array_chunk($monthlyActive, 3) as $chunk) {
                $quarterlyActive[] = array_sum($chunk);
            }
            $yearlyLabels = [];
            $yearlyNew = [];
            $yearlyActive = [];
            for ($year = now()->year - 4; $year <= now()->year; $year++) {
                $yearlyLabels[] = (string) $year;
                $yearlyNew[] = User::where('role', 'member')->whereYear('created_at', $year)->count();
                $yearlyActive[] = User::where('role', 'member')->where('status', 'active')->whereYear('created_at', $year)->count();
            }

            $repurchaseTotal = Repurchase::count();
            $repurchaseCompleted = Repurchase::where('status', 'approved')->count();
            $repurchasePending = Repurchase::where('status', 'pending')->count();
            $repurchaseCancelled = Repurchase::whereIn('status', ['rejected', 'cancelled'])->count();

            $recentMembers = User::where('role', 'member')->latest()->take(4)->get();

            $activities = collect();
            foreach (PinRequest::latest()->take(4)->get() as $row) {
                $activities->push([
                    'text' => 'Set request received from ' . ($row->name ?: $row->member_id),
                    'time' => optional($row->created_at)->diffForHumans(),
                    'stamp' => optional($row->created_at)->timestamp ?? 0,
                    'url' => route('admin.pin.request.list'),
                    'tone' => 'green',
                ]);
            }
            foreach (Kyc::with('user')->latest()->take(4)->get() as $row) {
                $activities->push([
                    'text' => 'KYC submitted by ' . ($row->user->name ?? 'a student'),
                    'time' => optional($row->created_at)->diffForHumans(),
                    'stamp' => optional($row->created_at)->timestamp ?? 0,
                    'url' => route('kyc.index'),
                    'tone' => 'blue',
                ]);
            }
            foreach (WalletTransaction::with('fromUser')->latest()->take(4)->get() as $row) {
                $activities->push([
                    'text' => 'Wallet request ' . $row->status . ' for ' . ($row->fromUser->name ?? 'a student'),
                    'time' => optional($row->created_at)->diffForHumans(),
                    'stamp' => optional($row->created_at)->timestamp ?? 0,
                    'url' => route('admin.payment.requests'),
                    'tone' => 'orange',
                ]);
            }
            foreach (Payment::latest()->take(4)->get() as $row) {
                $activities->push([
                    'text' => 'Payment ' . $row->status . ' for ' . $row->member_id,
                    'time' => optional($row->created_at)->diffForHumans(),
                    'stamp' => optional($row->created_at)->timestamp ?? 0,
                    'url' => route('payment.detail'),
                    'tone' => 'blue',
                ]);
            }
            $activities = $activities->sortByDesc('stamp')->take(4)->values();

            $enrollment = [
                'monthly' => ['labels' => $monthLabels, 'new' => $monthlyNew, 'active' => $monthlyActive],
                'quarterly' => ['labels' => ['Q1', 'Q2', 'Q3', 'Q4'], 'new' => $quarterlyNew, 'active' => $quarterlyActive],
                'yearly' => ['labels' => $yearlyLabels, 'new' => $yearlyNew, 'active' => $yearlyActive],
            ];
            $studentTrend = $trend();
            $activeTrend = $trend('active');

            return view('home.dashboard', compact(
                'user',
                'totalMembers',
                'activeMembers',
                'inactiveMembers',
                'totalBranches',
                'pendingKyc',
                'pendingRequests',
                'pendingIncomeRequests',
                'studentTrend',
                'activeTrend',
                'repurchaseTotal',
                'repurchaseCompleted',
                'repurchasePending',
                'repurchaseCancelled',
                'recentMembers',
                'activities',
                'enrollment',
            ));
        }

        // ✅ Member dashboard logic
        $noOfPins    = Epin::where('user_id', $user->memberId)->count();
        $totalAmount = Epin::where('user_id', $user->memberId)->sum('price');
        $usedPins    = Epin::where('user_id', $user->memberId)->where('status', 'used')->count();
        $unUsedPins  = Epin::where('user_id', $user->memberId)->where('status', 'un-used')->count();

        $referralPaid = Payment::where('member_id', $user->memberId)
            ->where('referral_number', $user->SponsorId)
            ->exists();

        $uplinePaid = Payment::where('member_id', $user->memberId)
            ->where('referral_number', $user->upline)
            ->exists();

        $branch = null;
        if ($user->role === 'member') {
            // ✅ सिर्फ latest active branch लाओ (user->branch_id की जरूरत नहीं)
            $branch = Branch::where('status', 'active')
                ->latest()
                ->first();
        }




        return view('home.dashboard', compact(
            'user',
            'noOfPins',
            'totalAmount',
            'usedPins',
            'unUsedPins',
            'referralPaid',
            'uplinePaid',
            'branch',

        ));
    }

    public function getReferalName(Request $request)
    {
        $sponsorId = $request->sponsorId;

        $user = User::where('memberId', $sponsorId)->first();

        if ($user) {
            return response()->json(['status' => 'success', 'name' => $user->name]); // Or SponsorIdname
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function check(Request $request)
    {


        $epin = $request->input('epin');
        $epinData = Epin::where('epin_number', $epin)->first();

        if (!$epinData) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'E-Pin does not exist.'
            ]);
        }

        if ($epinData->status === 'un-used') {
            return response()->json([
                'status' => 'un-used',
                'message' => 'E-Pin is valid and unused.'
            ]);
        } else {
            return response()->json([
                'status' => 'used',
                'message' => 'This E-Pin is already used.'
            ]);
        }
    }

    public function showChangeForm()
    {
        return view('auth.changepassword');
    }

    // 🔐 Update Password
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        // ✅ Verify old password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // ✅ Update
        $user->password = Hash::make($request->new_password);
        $user->backup_password = $request->new_password;
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }
}
