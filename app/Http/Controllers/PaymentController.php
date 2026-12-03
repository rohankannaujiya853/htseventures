<?php

namespace App\Http\Controllers;

use App\Models\Kyc;
use App\Models\Payment;
use App\Models\User;
use App\Services\IncomeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(private IncomeService $incomeService)
    {
    }

    public function index()
    {
        $user = auth()->user();
        $referral = User::where('memberId', $user->SponsorId)->first();
        $kyc = $referral ? Kyc::where('user_id', $referral->id)->first() : null;

        return view('payment.create', compact('user', 'referral', 'kyc'));
    }

    public function memberHistory()
    {
        $user = auth()->user();

        $payments = Payment::where('member_id', $user->memberId)
            ->where('type', 'referral')
            ->latest()
            ->get();

        return view('payment.payment_history', compact('payments'));
    }

    public function paymentHistory()
    {
        $user = auth()->user();

        $payments = Payment::where('member_id', $user->memberId)
            ->where('type', 'upline')
            ->latest()
            ->get();

        return view('payment.upline_history', compact('payments'));
    }

    public function showUplineForm()
    {
        $user = auth()->user();
        $upline = User::where('memberId', $user->upline)->first();

        return view('payment.upline_form', compact('user', 'upline'));
    }

    public function payment_detail()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $payments = Payment::orderBy('created_at', 'desc')->get();
        } elseif ($user->role === 'member') {
            $referredMemberIds = User::where('SponsorId', $user->memberId)->pluck('memberId')->toArray();
            $referredMemberIds[] = $user->memberId;

            $payments = Payment::whereIn('member_id', $referredMemberIds)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $payments = Payment::where('member_id', $user->memberId)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('payment.payment_detail', compact('payments'));
    }

    public function approve($id)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($id);

        $canApprove = $user->role === 'admin' || $payment->referral_number === $user->memberId;
        if (!$canApprove) {
            return back()->with('error', 'Unauthorized action.');
        }

        if ($payment->status === 'approved') {
            return back()->with('info', 'Payment already approved.');
        }

        DB::transaction(function () use ($payment) {
            $payment->status = 'approved';
            $payment->save();

            $member = User::where('memberId', $payment->member_id)->first();
            if ($member && $member->status !== 'active') {
                $member->status = 'active';
                $member->save();
                $this->incomeService->processActivation($member->fresh());
            }
        });

        return back()->with('success', 'Payment approved and member activated.');
    }

    public function reject($id)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($id);

        $canReject = $user->role === 'admin' || $payment->referral_number === $user->memberId;
        if (!$canReject) {
            return back()->with('error', 'Unauthorized action.');
        }

        if ($payment->status === 'approved') {
            return back()->with('error', 'Cannot reject an approved payment.');
        }

        $payment->status = 'rejected';
        $payment->save();

        return back()->with('success', 'Payment rejected.');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'memberId' => 'required|string|max:255',
                'SponsorId' => 'required|string|max:255',
                'transaction_id' => 'required|string|max:255',
                'amount' => 'required|numeric',
                'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $member = User::where('memberId', $request->memberId)->first();
            if ($member && abs((float) $request->amount - (float) $member->package) > 0.01) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Payment amount must match your package (₹' . $member->package . ').'
                );
            }

            $referral = User::where('memberId', $request->SponsorId)->first();
            if (!$referral) {
                return redirect()->back()->with('error', 'Referral user not found.');
            }

            $kyc = Kyc::where('user_id', $referral->id)->first();

            $imagePath = null;
            if ($request->hasFile('screenshot')) {
                $image = $request->file('screenshot');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('screenshots', $imageName, 'public');
            }

            Payment::create([
                'member_id' => $request->memberId,
                'referral_number' => $request->SponsorId,
                'upi_number' => $referral->upi ?: '',
                'transaction_id' => $request->transaction_id,
                'amount' => $request->amount,
                'screenshot' => $imagePath,
                'type' => 'referral',
                'status' => 'pending',
                'account_holder_name' => $kyc->account_holder_name ?? null,
                'account_number' => $kyc->account_number ?? null,
                'ifsc_code' => $kyc->ifsc_code ?? null,
                'bank_name' => $kyc->bank_name ?? null,
            ]);

            return redirect()->route('payment.detail')->with('success', 'Payment submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong while submitting payment. Please try again.');
        }
    }

    public function storeUplinePayment(Request $request)
    {
        $request->validate([
            'memberId' => 'required|string',
            'uplineId' => 'required|string',
            'transaction_id' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $upline = User::where('memberId', $request->uplineId)->first();
        if (!$upline) {
            return back()->with('error', 'Upline not found.');
        }

        $kyc = Kyc::where('user_id', $upline->id)->first();

        $imagePath = null;
        if ($request->hasFile('screenshot')) {
            $image = $request->file('screenshot');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('screenshots', $imageName, 'public');
        }

        Payment::create([
            'member_id' => $request->memberId,
            'referral_number' => $request->uplineId,
            'upi_number' => $upline->upi ?: '',
            'transaction_id' => $request->transaction_id,
            'amount' => $request->amount,
            'screenshot' => $imagePath,
            'type' => 'upline',
            'status' => 'pending',
            'account_holder_name' => $kyc->account_holder_name ?? null,
            'account_number' => $kyc->account_number ?? null,
            'ifsc_code' => $kyc->ifsc_code ?? null,
            'bank_name' => $kyc->bank_name ?? null,
        ]);

        return redirect()->route('payment.detail')->with('success', 'Upline Payment submitted successfully!');
    }
}
