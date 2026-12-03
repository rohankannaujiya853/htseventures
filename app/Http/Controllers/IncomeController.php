<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\IncomeService;
use App\Services\PlanConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{
    public function __construct(private IncomeService $incomeService)
    {
    }

    public function distributeForm()
    {
        $members = User::where('role', 'member')->orderBy('name')->get(['id', 'memberId', 'name']);

        return view('admin.income_distribute', compact('members'));
    }

    public function distributePost(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:users,memberId',
            'amount' => 'required|numeric|min:1',
        ]);

        $user = User::where('memberId', $request->member_id)->firstOrFail();

        return $this->distribute($user->id, (float) $request->amount);
    }

    public function distribute($userId, $earningAmount)
    {
        $user = User::findOrFail($userId);
        $earningAmount = (float) $earningAmount;

        if ($earningAmount <= 0) {
            return back()->with('error', 'Invalid amount.');
        }

        DB::transaction(function () use ($user, $earningAmount) {
            $tds = $earningAmount * PlanConfig::percent('tds_percent', 5);
            $admin = $earningAmount * PlanConfig::percent('admin_charge_percent', 5);
            $afterCharges = $earningAmount - ($tds + $admin);
            $donationAmount = $afterCharges * PlanConfig::percent('army_donation_percent', 2);
            $netIncome = $afterCharges - $donationAmount;

            $this->incomeService->credit(
                $user,
                $netIncome,
                'distributed_income',
                'Income credited after TDS, admin charge and army donation'
            );

            WalletTransaction::create([
                'from_user_id' => null,
                'to_user_id' => $user->id,
                'amount' => $netIncome,
                'tds' => $tds,
                'admin_charge' => $admin,
                'net_amount' => $netIncome,
                'description' => 'Income credited after deductions',
                'status' => 'approved',
            ]);

            Donation::create([
                'user_id' => $user->id,
                'amount' => $donationAmount,
                'name' => $user->name,
            ]);

            $sponsor = $this->incomeService->findSponsor($user);
            if ($sponsor) {
                $referralIncome = round($earningAmount * PlanConfig::percent('referral_percent', 2), 2);
                $this->incomeService->credit(
                    $sponsor,
                    $referralIncome,
                    'Referral_income',
                    'Direct Referral Income'
                );

                WalletTransaction::create([
                    'from_user_id' => $user->id,
                    'to_user_id' => $sponsor->id,
                    'amount' => $referralIncome,
                    'description' => 'Direct Referral Income',
                    'status' => 'approved',
                ]);
            }
        });

        return back()->with('success', 'Income distributed successfully.');
    }

    public function donationHistory()
    {
        $donations = Donation::with('user')->latest()->get();
        return view('donations.index', compact('donations'));
    }
}
