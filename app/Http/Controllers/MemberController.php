<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\LevelIncome;
use App\Models\User;
use App\Models\Wallet;
use App\Services\IncomeService;
use App\Services\TeamTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function __construct(
        private IncomeService $incomeService,
        private TeamTreeService $teamTree,
    ) {
    }

    public function active()
    {
        $members = User::where('status', 'active')->get();
        return view('user_member.active_member', compact('members'));
    }

    public function inactive()
    {
        $members = User::where('status', 'inactive')->get();
        return view('user_member.inactive_member', compact('members'));
    }

    public function viewAll(Request $request)
    {
        $members = User::orderBy('id', 'DESC')->paginate(10);
        return view('user_member.view_all_members', compact('members'));
    }

    /**
     * 🔹 Main method to show level team with overflow logic
     */
    public function showLevelTeam($id)
    {
        $rootMember = User::where('memberId', $id)->firstOrFail();

        // Get all level income configurations
        $levels = LevelIncome::orderBy('level')->get();

        // Calculate overall statistics
        $allDownlines = $this->getAllDownlines($rootMember->memberId);
        $totalMembers = $allDownlines->count();
        $activeMembers = $allDownlines->where('status', 'active')->count();
        $inactiveMembers = $allDownlines->where('status', 'inactive')->count();

        // Get direct referrals (max 5)
        $directReferrals = User::where('SponsorId', $rootMember->memberId)->count();
        $overflowMembers = max(0, $directReferrals - $this->teamTree->maxDirect());

        // Process each level
        foreach ($levels as $level) {
            $levelData = $this->calculateLevelData($rootMember->memberId, $level->level);

            $level->total_members = $levelData['total'];
            $level->current_members = $levelData['active'];
            $level->inactive_members = $levelData['inactive'];
            $level->direct_referrals = $levelData['direct'];
            $level->overflow_members = $levelData['overflow'];

            // Determine if level is complete
            $level->status = ($levelData['active'] >= $level->members) ? 'Done' : 'Pending';
        }

        return view('level.mylevel', compact(
            'levels',
            'rootMember',
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'directReferrals',
            'overflowMembers'
        ));
    }

    /**
     * 🔹 Calculate level-specific data with overflow logic
     */
    private function calculateLevelData($memberId, $targetLevel)
    {
        if ($targetLevel == 1) {
            // Level 1: Direct referrals only (max 5)
            $directMembers = User::where('SponsorId', $memberId)
                ->limit($this->teamTree->maxDirect())
                ->get();

            $totalDirect = User::where('SponsorId', $memberId)->count();
            $overflow = max(0, $totalDirect - $this->teamTree->maxDirect());

            return [
                'total' => $directMembers->count(),
                'active' => $directMembers->where('status', 'active')->count(),
                'inactive' => $directMembers->where('status', 'inactive')->count(),
                'direct' => $directMembers->count(),
                'overflow' => $overflow
            ];
        }

        // For Level 2+: Get members at that specific level
        $levelMembers = $this->getMembersAtLevel($memberId, $targetLevel);

        return [
            'total' => $levelMembers->count(),
            'active' => $levelMembers->where('status', 'active')->count(),
            'inactive' => $levelMembers->where('status', 'inactive')->count(),
            'direct' => 0, // Only level 1 has direct referrals
            'overflow' => 0
        ];
    }

    /**
     * 🔹 Get all members at a specific level (recursive with overflow)
     */
    private function getMembersAtLevel($sponsorId, $targetLevel, $currentLevel = 1)
    {
        return $this->teamTree->membersAtLevel((string) $sponsorId, (int) $targetLevel, (int) $currentLevel);
    }

    /**
     * 🔹 Get all downline members (all levels combined)
     */
    private function getAllDownlines($memberId, $maxDepth = 10)
    {
        $allMembers = collect();
        $currentLevel = User::where('SponsorId', $memberId)->get();

        $depth = 1;
        while ($currentLevel->isNotEmpty() && $depth <= $maxDepth) {
            $allMembers = $allMembers->merge($currentLevel);

            $nextLevel = collect();
            foreach ($currentLevel as $member) {
                $children = User::where('SponsorId', $member->memberId)->get();
                $nextLevel = $nextLevel->merge($children);
            }

            $currentLevel = $nextLevel;
            $depth++;
        }

        return $allMembers;
    }

    /**
     * 🔹 Handle overflow placement when adding new member
     * Call this method when registering a new member
     */
    public function findPlacementSponsor($originalSponsorId)
    {
        return $this->teamTree->findPlacementSponsor((string) $originalSponsorId);
    }

    /**
     * 🔹 AJAX Live Search Method
     */
    public function liveSearch(Request $request)
    {
        $search = $request->input('search');

        $members = User::query()
            ->where('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->orWhere('phone', 'LIKE', "%$search%")
            ->orWhere('country', 'LIKE', "%$search%")
            ->orWhere('memberId', 'LIKE', "%$search%")
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($members);
    }

    /**
     * 🔹 Update member with status change handling
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'status' => 'required|in:active,inactive',
        ]);

        $member = User::with('kyc')->findOrFail($id);
        $oldStatus = $member->status;
        $request->merge(\App\Models\Kyc::normalize($request->all()));
        $rules = \App\Models\Kyc::rules();
        if ($member->kyc) {
            foreach (['account_number', 'ifsc_code', 'aadhaar_number', 'pan_number'] as $field) {
                if ((string) $request->input($field) === (string) $member->kyc->{$field}) {
                    $rules[$field] = 'nullable|string|max:100';
                }
            }
        }
        $request->validate($rules, \App\Models\Kyc::messages());

        // Update member details
        $member->name = $request->name;
        $member->email = $request->email;
        $member->phone = $request->phone;
        $member->status = $request->status;
        $member->save();

        // Refresh to get updated data
        $member->refresh();

        Log::info('Member status changed', [
            'member_id' => $member->id,
            'old_status' => $oldStatus,
            'new_status' => $member->status,
            'request_status' => $request->status
        ]);

        $kycData = \App\Models\Kyc::normalize($request->all());
        $hasKycValue = collect($kycData)->contains(fn ($value) => filled($value));
        if ($hasKycValue || $member->kyc) {
            $member->kyc()->updateOrCreate(['user_id' => $member->id], $kycData);
        }

        // Handle status change from inactive to active
        if ($oldStatus !== 'active' && $request->status === 'active') {
            $this->incomeService->processActivation($member);
        }

        return redirect()->route('members.view.all')->with('success', 'Member updated successfully.');
    }

    public function showLevelDetails($memberId, $level)
    {
        $rootMember = User::where('memberId', $memberId)->firstOrFail();
        $members = $this->getMembersAtLevel($rootMember->memberId, (int) $level);
        $levelConfig = LevelIncome::where('level', $level)->first();

        return view('level.level_details', compact('rootMember', 'members', 'level', 'levelConfig'));
    }

    /**
     * 🔹 Edit member page
     */
    public function edit($id)
    {
        $member = User::with('kyc')->findOrFail($id);
        return view('user_member.member_edit', compact('member'));
    }

    /**
     * 🔹 Show referrals for a member
     */
    public function showReferrals($memberId)
    {
        $referrer = User::where('memberId', $memberId)->first();

        if (!$referrer) {
            return redirect()->back()->with('error', 'Referrer not found.');
        }

        $referrals = User::where('SponsorId', $referrer->memberId)->get();

        return view('team_manager.my_direct', compact('referrer', 'referrals'));
    }
}
