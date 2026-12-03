<?php

namespace App\Http\Controllers;

use App\Models\SisterSpotClaim;
use App\Services\IncomeService;
use App\Services\ReferralEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SisterSpotClaimController extends Controller
{
    public function __construct(
        private ReferralEligibilityService $eligibility,
        private IncomeService $incomeService,
    ) {
    }

    public function index()
    {
        $user = Auth::user();
        $claims = SisterSpotClaim::where('user_id', $user->id)->latest()->get();
        $eligible = $this->eligibility->hasMinimumAnnualReferrals($user);

        return view('benefits.sister_spot_index', compact('claims', 'eligible'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $year = (int) now()->year;

        if (!$this->eligibility->hasMinimumAnnualReferrals($user, $year)) {
            return back()->with('error', 'You need at least 5 active referrals this year for Sister Spot Fund.');
        }

        if (SisterSpotClaim::where('user_id', $user->id)->where('claim_year', $year)->exists()) {
            return back()->with('error', 'You can claim Sister Spot Fund only once per year.');
        }

        $request->validate([
            'amount_requested' => 'required|numeric|min:1|max:50000',
            'description' => 'nullable|string|max:2000',
            'document' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('sister_spot_claims', 'public');
        }

        SisterSpotClaim::create([
            'user_id' => $user->id,
            'claim_year' => $year,
            'amount_requested' => $request->amount_requested,
            'status' => 'pending',
            'description' => $request->description,
            'document' => $path,
        ]);

        return back()->with('success', 'Sister Spot claim submitted.');
    }

    public function adminIndex()
    {
        $this->ensureAdmin();
        $claims = SisterSpotClaim::with('user')->latest()->paginate(25);

        return view('benefits.sister_spot_admin', compact('claims'));
    }

    public function adminApprove(Request $request, $id)
    {
        $this->ensureAdmin();
        $claim = SisterSpotClaim::with('user')->findOrFail($id);

        if ($claim->status !== 'pending') {
            return back()->with('error', 'Claim already processed.');
        }

        $request->validate(['amount_approved' => 'required|numeric|min:1']);

        $amount = (float) $request->amount_approved;
        $user = $claim->user;

        if ($user) {
            $this->incomeService->credit(
                $user,
                $amount,
                'sister_spot_fund',
                'Sister Spot fund claim for year ' . $claim->claim_year
            );
        }

        $claim->update([
            'amount_approved' => $amount,
            'status' => 'approved',
            'paid_at' => now(),
            'admin_remark' => $request->input('admin_remark'),
        ]);

        return back()->with('success', 'Sister Spot claim approved.');
    }

    public function adminReject(Request $request, $id)
    {
        $this->ensureAdmin();
        $claim = SisterSpotClaim::findOrFail($id);
        $claim->update([
            'status' => 'rejected',
            'admin_remark' => $request->input('admin_remark'),
        ]);

        return back()->with('success', 'Claim rejected.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}