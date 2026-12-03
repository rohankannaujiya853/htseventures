<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\IncomeService;
use App\Services\PlanConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function __construct(private IncomeService $incomeService)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $finalBalance = $this->incomeService->balance($user);
        $wallet = (object) ['total_amount' => $finalBalance, 'balance' => $finalBalance];

        $totalTransactions = WalletTransaction::where('from_user_id', $user->id)
            ->orWhere('to_user_id', $user->id)
            ->count();

        $thisMonthTotal = WalletTransaction::where(function ($query) use ($user) {
            $query->where('from_user_id', $user->id)
                ->orWhere('to_user_id', $user->id);
        })
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $lastTransaction = WalletTransaction::where(function ($query) use ($user) {
            $query->where('from_user_id', $user->id)
                ->orWhere('to_user_id', $user->id);
        })
            ->latest()
            ->first();

        return view('wallet.index', compact(
            'wallet',
            'finalBalance',
            'totalTransactions',
            'thisMonthTotal',
            'lastTransaction'
        ));
    }

    public function history()
    {
        $userId = Auth::id();

        $walletLogs = Income::where('user_id', $userId)
            ->where(function ($q) {
                $q->where('cr', '>', 0)->orWhere('dr', '>', 0);
            })
            ->orderByDesc('created_at')
            ->get();

        $transactions = WalletTransaction::where(function ($q) use ($userId) {
            $q->where('from_user_id', $userId)
                ->orWhere('to_user_id', $userId);
        })
            ->orderByDesc('created_at')
            ->get();

        return view('wallet.history', compact('walletLogs', 'transactions'));
    }

    public function sendToAdminForm()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        $minWithdrawal = PlanConfig::number('min_withdrawal', 1);
        $tdsPercent = PlanConfig::number('tds_percent', 5);
        $adminPercent = PlanConfig::number('admin_charge_percent', 5);

        return view('wallet.send_to_admin', compact('user', 'wallet', 'minWithdrawal', 'tdsPercent', 'adminPercent'));
    }

    public function sendToAdmin(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'amount' => 'required|numeric|min:' . PlanConfig::number('min_withdrawal', 1),
        ]);

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            return back()->with('error', 'Admin user not found!');
        }

        $amount = (float) $request->amount;
        $tds = $amount * PlanConfig::percent('tds_percent', 5);
        $adminCharge = $amount * PlanConfig::percent('admin_charge_percent', 5);
        $netAmount = $amount - ($tds + $adminCharge);

        try {
            DB::transaction(function () use ($user, $admin, $amount, $tds, $adminCharge, $netAmount) {
                $debited = $this->incomeService->debit(
                    $user,
                    $amount,
                    'withdraw_request',
                    'Withdraw request sent to admin'
                );

                if (!$debited) {
                    throw new \RuntimeException('Insufficient balance!');
                }

                $adminWallet = Wallet::firstOrCreate(['user_id' => $admin->id], ['balance' => 0]);
                $adminWallet->increment('balance', $netAmount);

                WalletTransaction::create([
                    'from_user_id' => $user->id,
                    'to_user_id' => $admin->id,
                    'amount' => $amount,
                    'tds' => $tds,
                    'admin_charge' => $adminCharge,
                    'net_amount' => $netAmount,
                    'description' => 'Sent to Admin',
                    'status' => 'pending',
                ]);

                $sponsor = $this->incomeService->findSponsor($user);
                if ($sponsor) {
                    $referralAmount = round($amount * PlanConfig::percent('withdraw_referral_percent', 2), 2);
                    $this->incomeService->credit(
                        $sponsor,
                        $referralAmount,
                        'Referral_income',
                        'Direct Referral from Member ID: ' . $user->memberId
                    );

                    WalletTransaction::create([
                        'from_user_id' => $admin->id,
                        'to_user_id' => $sponsor->id,
                        'amount' => $referralAmount,
                        'description' => 'Direct Referral Income from Member ID: ' . $user->memberId,
                        'status' => 'approved',
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('wallet.history')->with('success', 'Withdraw request sent to admin successfully.');
    }
}
