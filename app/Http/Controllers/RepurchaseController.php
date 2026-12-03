<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Services\PlanConfig;
use App\Models\LevelIncome;
use App\Models\Repurchase;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RepurchaseController extends Controller
{
    private function ensureAdmin()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $repurchases = Repurchase::with(['user', 'creator'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('repurchase.index', compact('repurchases'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('repurchase.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'member_id' => 'required|string|exists:users,memberId',
            'amount' => 'required|numeric|min:1',
            'package' => 'nullable|string|max:50',
            'product_name' => 'nullable|string|max:255',
            'remark' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $member = User::where('memberId', $request->member_id)->firstOrFail();

        $repurchase = Repurchase::create([
            'user_id' => $member->id,
            'member_id' => $member->memberId,
            'amount' => $request->amount,
            'package' => $request->package,
            'product_name' => $request->product_name,
            'remark' => $request->remark,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        if ($repurchase->status === 'approved') {
            $this->distributeRepurchaseIncome($repurchase);
        }

        return redirect()->route('repurchase.index')->with('success', 'Repurchase created successfully.');
    }

    public function show($id)
    {
        $this->ensureAdmin();

        $repurchase = Repurchase::with(['user', 'creator'])->findOrFail($id);

        $incomes = Income::where('work', 'repurchase_income')
            ->where('remark', 'LIKE', '%Repurchase #' . $repurchase->id . '%')
            ->with('user')
            ->get();

        return view('repurchase.show', compact('repurchase', 'incomes'));
    }

    public function edit($id)
    {
        $this->ensureAdmin();

        $repurchase = Repurchase::with('user')->findOrFail($id);

        return view('repurchase.edit', compact('repurchase'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $repurchase = Repurchase::findOrFail($id);
        $oldStatus = $repurchase->status;

        $request->validate([
            'member_id' => 'required|string|exists:users,memberId',
            'amount' => 'required|numeric|min:1',
            'package' => 'nullable|string|max:50',
            'product_name' => 'nullable|string|max:255',
            'remark' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $member = User::where('memberId', $request->member_id)->firstOrFail();

        $repurchase->update([
            'user_id' => $member->id,
            'member_id' => $member->memberId,
            'amount' => $request->amount,
            'package' => $request->package,
            'product_name' => $request->product_name,
            'remark' => $request->remark,
            'status' => $request->status,
        ]);

        if ($oldStatus !== 'approved' && $repurchase->status === 'approved' && !$repurchase->distributed_at) {
            $this->distributeRepurchaseIncome($repurchase->fresh());
        }

        return redirect()->route('repurchase.index')->with('success', 'Repurchase updated successfully.');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        $repurchase = Repurchase::findOrFail($id);

        if ($repurchase->status === 'approved' && $repurchase->distributed_at) {
            $this->reverseRepurchaseIncome($repurchase);
        }

        $repurchase->delete();

        return redirect()->route('repurchase.index')->with('success', 'Repurchase deleted successfully.');
    }

    public function approve($id)
    {
        $this->ensureAdmin();

        $repurchase = Repurchase::findOrFail($id);

        if ($repurchase->status === 'approved') {
            return back()->with('error', 'Already approved.');
        }

        $repurchase->update(['status' => 'approved']);

        if (!$repurchase->distributed_at) {
            $this->distributeRepurchaseIncome($repurchase->fresh());
        }

        return back()->with('success', 'Repurchase approved and income distributed.');
    }

    public function myHistory()
    {
        $user = Auth::user();

        $repurchases = Repurchase::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('repurchase.my_history', compact('repurchases'));
    }

    public function memberStore(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->status !== 'active') {
            return back()->with('error', 'Activate your ID before submitting a repurchase.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'product_name' => 'required|string|max:255',
            'remark' => 'nullable|string|max:1000',
        ]);

        Repurchase::create([
            'user_id' => $user->id,
            'member_id' => $user->memberId,
            'amount' => $request->amount,
            'package' => (string) $user->package,
            'product_name' => $request->product_name,
            'remark' => $request->remark,
            'status' => 'pending',
            'created_by' => $user->id,
        ]);

        return back()->with('success', 'Repurchase submitted. After approval you receive 8%, and your upline receives 2% to 4% by level.');
    }

    private function distributeRepurchaseIncome(Repurchase $repurchase): void
    {
        if ($repurchase->distributed_at) {
            return;
        }

        $buyer = User::find($repurchase->user_id);
        if (!$buyer) {
            return;
        }

        DB::transaction(function () use ($repurchase, $buyer) {
            $selfPercent = PlanConfig::number('self_repurchase_percent', 8);
            $selfAmount = round(((float) $repurchase->amount) * $selfPercent / 100, 2);
            if ($selfAmount > 0) {
                $buyerWallet = Wallet::firstOrCreate(
                    ['user_id' => $buyer->id],
                    ['balance' => 0]
                );
                $buyerWallet->increment('balance', $selfAmount);
                Income::create([
                    'user_id' => $buyer->id,
                    'cr' => $selfAmount,
                    'dr' => 0,
                    'total_amount' => $buyerWallet->fresh()->balance,
                    'work' => 'repurchase_income',
                    'remark' => 'Self repurchase ' . $selfPercent . '% - Repurchase #' . $repurchase->id,
                    'status' => 1,
                ]);
            }

            $current = $buyer;

            $maxLevels = max(1, (int) PlanConfig::number('max_levels', 13));

            for ($level = 1; $level <= $maxLevels; $level++) {
                $sponsorId = $current->SponsorId ?: $current->sponsorId;
                if (!$sponsorId) {
                    break;
                }

                $sponsor = User::where('memberId', $sponsorId)->first();
                if (!$sponsor) {
                    break;
                }

                $levelIncome = LevelIncome::where('level', $level)->first();
                $percent = $levelIncome
                    ? (float) str_replace('%', '', (string) $levelIncome->repurchase_income)
                    : 0;

                if ($percent > 0) {
                    $amount = round(((float) $repurchase->amount) * $percent / 100, 2);

                    if ($amount > 0) {
                        $wallet = Wallet::firstOrCreate(
                            ['user_id' => $sponsor->id],
                            ['balance' => 0]
                        );
                        $wallet->increment('balance', $amount);

                        Income::create([
                            'user_id' => $sponsor->id,
                            'cr' => $amount,
                            'dr' => 0,
                            'total_amount' => $wallet->fresh()->balance,
                            'work' => 'repurchase_income',
                            'remark' => 'Repurchase income L' . $level . ' (' . $percent . '%) from '
                                . $buyer->name . ' (' . $buyer->memberId . ') - Repurchase #' . $repurchase->id,
                            'status' => 1,
                        ]);
                    }
                }

                $current = $sponsor;
            }

            $repurchase->update(['distributed_at' => now()]);
        });
    }

    private function reverseRepurchaseIncome(Repurchase $repurchase): void
    {
        DB::transaction(function () use ($repurchase) {
            $incomes = Income::where('work', 'repurchase_income')
                ->where('remark', 'LIKE', '%Repurchase #' . $repurchase->id . '%')
                ->get();

            foreach ($incomes as $income) {
                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $income->user_id],
                    ['balance' => 0]
                );

                $wallet->decrement('balance', (float) $income->cr);

                Income::create([
                    'user_id' => $income->user_id,
                    'cr' => 0,
                    'dr' => (float) $income->cr,
                    'total_amount' => $wallet->fresh()->balance,
                    'work' => 'repurchase_income_reverse',
                    'remark' => 'Reversed repurchase income for Repurchase #' . $repurchase->id,
                    'status' => 1,
                ]);

                $income->delete();
            }
        });
    }
}
