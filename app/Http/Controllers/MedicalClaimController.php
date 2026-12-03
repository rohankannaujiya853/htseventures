<?php

namespace App\Http\Controllers;

use App\Models\MedicalClaim;
use App\Models\User;
use App\Services\IncomeService;
use App\Services\ReferralEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalClaimController extends Controller
{
    public function __construct(
        private ReferralEligibilityService $eligibility,
        private IncomeService $incomeService,
    ) {
    }

    public function index()
    {
        $user = Auth::user();
        $claims = MedicalClaim::where('user_id', $user->id)->latest()->get();
        $cap = $this->eligibility->medicalCapForUser($user);
        $eligible = $this->eligibility->hasMinimumAnnualReferrals($user);
        $level = $this->eligibility->highestQualifiedLevel($user);

        return view('benefits.medical_index', compact('claims', 'cap', 'eligible', 'level'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $year = (int) now()->year;

        if (!$this->eligibility->hasMinimumAnnualReferrals($user, $year)) {
            return back()->with('error', 'You need at least 5 active referrals this year to claim Medical Fund.');
        }

        $cap = $this->eligibility->medicalCapForUser($user);
        if ($cap === null) {
            return back()->with('error', 'Medical fund is not set for your completed level.');
        }

        if (MedicalClaim::where('user_id', $user->id)->where('claim_year', $year)->exists()) {
            return back()->with('error', 'You can claim Medical Fund only once per year.');
        }

        $request->validate([
            'amount_requested' => 'required|numeric|min:1|max:' . $cap,
            'description' => 'nullable|string|max:2000',
            'document' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('medical_claims', 'public');
        }

        MedicalClaim::create([
            'user_id' => $user->id,
            'claim_year' => $year,
            'qualified_level' => $this->eligibility->highestQualifiedLevel($user),
            'amount_requested' => $request->amount_requested,
            'status' => 'pending',
            'description' => $request->description,
            'document' => $path,
        ]);

        return back()->with('success', 'Medical claim submitted for admin approval.');
    }

    public function adminIndex()
    {
        $this->ensureAdmin();
        $claims = MedicalClaim::with('user')->latest()->paginate(25);

        return view('benefits.medical_admin', compact('claims'));
    }

    public function adminApprove(Request $request, $id)
    {
        $this->ensureAdmin();
        $claim = MedicalClaim::with('user')->findOrFail($id);

        if ($claim->status !== 'pending') {
            return back()->with('error', 'Claim already processed.');
        }

        $request->validate([
            'amount_approved' => 'required|numeric|min:1',
        ]);

        $amount = (float) $request->amount_approved;
        $user = $claim->user;

        if ($user) {
            $this->incomeService->credit(
                $user,
                $amount,
                'medical_fund',
                'Medical fund claim approved for year ' . $claim->claim_year
            );
        }

        $claim->update([
            'amount_approved' => $amount,
            'status' => 'approved',
            'paid_at' => now(),
            'admin_remark' => $request->input('admin_remark'),
        ]);

        return back()->with('success', 'Medical claim approved and credited.');
    }

    public function adminReject(Request $request, $id)
    {
        $this->ensureAdmin();
        $claim = MedicalClaim::findOrFail($id);
        $claim->update([
            'status' => 'rejected',
            'admin_remark' => $request->input('admin_remark'),
        ]);

        return back()->with('success', 'Medical claim rejected.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}