<?php

namespace App\Http\Controllers;

use App\Models\MarriageApplication;
use App\Models\MarriageFundPool;
use App\Services\MarriageFundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarriageFundController extends Controller
{
    public function __construct(private MarriageFundService $marriageFund)
    {
    }

    public function memberIndex()
    {
        $user = Auth::user();
        $poolYear = (int) now()->year - 1;
        $distributionYear = (int) now()->year;

        $applications = MarriageApplication::where('user_id', $user->id)->latest()->get();
        $pools = MarriageFundPool::orderByDesc('year')->limit(5)->get();

        return view('benefits.marriage_index', compact('applications', 'pools', 'poolYear', 'distributionYear'));
    }

    public function memberStore(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'spouse_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'pool_year' => 'required|integer|min:2020|max:2100',
            'distribution_year' => 'required|integer|min:2020|max:2100',
            'document' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if ((int) $request->distribution_year <= (int) $request->pool_year) {
            return back()->with('error', 'Distribution year must be after pool year.')->withInput();
        }

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('marriage_docs', 'public');
        }

        MarriageApplication::create([
            'user_id' => $user->id,
            'member_id' => $user->memberId,
            'pool_year' => (int) $request->pool_year,
            'distribution_year' => (int) $request->distribution_year,
            'applicant_name' => $request->applicant_name,
            'spouse_name' => $request->spouse_name,
            'notes' => $request->notes,
            'document' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Marriage fund application submitted.');
    }

    public function adminPools()
    {
        $this->ensureAdmin();
        $pools = MarriageFundPool::withCount('contributions')->orderByDesc('year')->get();
        $applications = MarriageApplication::with('user')->latest()->paginate(25);

        return view('benefits.marriage_admin', compact('pools', 'applications'));
    }

    public function adminApproveApplication($id)
    {
        $this->ensureAdmin();
        $app = MarriageApplication::findOrFail($id);
        $app->update(['status' => 'approved']);

        return back()->with('success', 'Application approved for distribution.');
    }

    public function adminRejectApplication($id)
    {
        $this->ensureAdmin();
        $app = MarriageApplication::findOrFail($id);
        $app->update(['status' => 'rejected']);

        return back()->with('success', 'Application rejected.');
    }

    public function adminDistribute(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'pool_year' => 'required|integer',
            'distribution_year' => 'required|integer',
        ]);

        $result = $this->marriageFund->distributePoolForYear(
            (int) $request->distribution_year,
            (int) $request->pool_year
        );

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', sprintf(
            'Distributed ₹%s to %d marriages (₹%s each).',
            number_format($result['total'], 2),
            $result['marriages'],
            number_format($result['per_person'], 2)
        ));
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}