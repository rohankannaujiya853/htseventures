<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\IncomeService;
use Illuminate\Support\Facades\Auth;

class AdminPaymentController extends Controller
{
    public function __construct(private IncomeService $incomeService)
    {
    }

    public function index()
    {
        $requests = WalletTransaction::with(['fromUser.kyc'])
            ->where('to_user_id', Auth::id())
            ->where('description', 'Sent to Admin')
            ->latest()
            ->get();

        return view('admin.member_request', compact('requests'));
    }

    public function approve($id)
    {
        $txn = WalletTransaction::findOrFail($id);
        if ($txn->status !== 'pending') {
            return back()->with('info', 'This request is already processed.');
        }

        $txn->status = 'approved';
        $txn->save();

        return back()->with('success', 'Payment request approved successfully.');
    }

    public function reject($id)
    {
        $transaction = WalletTransaction::findOrFail($id);

        if ($transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'This transaction has already been processed.');
        }

        $fromUser = User::find($transaction->from_user_id);
        if ($fromUser) {
            $this->incomeService->credit(
                $fromUser,
                (float) $transaction->amount,
                'Refund',
                'Amount refunded after rejection of transaction #' . $transaction->id
            );
        }

        $admin = User::find($transaction->to_user_id);
        if ($admin) {
            $adminWallet = Wallet::firstOrCreate(['user_id' => $admin->id], ['balance' => 0]);
            $refundAdmin = (float) ($transaction->net_amount ?: $transaction->amount);
            if ((float) $adminWallet->balance >= $refundAdmin) {
                $adminWallet->decrement('balance', $refundAdmin);
            }
        }

        $transaction->status = 'rejected';
        $transaction->save();

        return redirect()->back()->with('success', 'Transaction rejected and amount refunded to wallet.');
    }
}
