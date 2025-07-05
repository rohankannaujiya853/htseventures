<?php

namespace App\Http\Controllers;

use App\Models\Kyc;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
//    public function index()
//     {
//         return view('payment.create');
//     }


public function index()
{
    $user = auth()->user();
    $referral = User::where('memberId', $user->SponsorId)->first();
    $kyc = $referral ? Kyc::where('user_id', $referral->id)->first() : null;

    return view('payment.create', compact('user', 'referral', 'kyc'));
}




// public function memberHistory()
// {
//     $user = auth()->user();

//     // Filter only current member's payments
//     $payments = Payment::where('member_id', $user->memberId)->latest()->get();

//     return view('payment.payment_history', compact('payments'));
// }
// public function paymentHistory()
// {
//     $user = auth()->user();
//     $payments = Payment::where('member_id', $user->memberId)->latest()->get();
//     return view('payment.upline_history', compact('payments'));
// }


// ✅ Member => Referral Payment History
public function memberHistory()
{
    // return 'hello';
    $user = auth()->user();

    $payments = Payment::where('member_id', $user->memberId)
                ->where('type', 'referral')   // 👈 Filter only referral type
                ->latest()
                ->get();

    return view('payment.payment_history', compact('payments'));
}

// ✅ Member => Upline Payment History
public function paymentHistory()
{
    // return 'helo';
    $user = auth()->user();

    $payments = Payment::where('member_id', $user->memberId)
                ->where('type', 'upline')     // 👈 Filter only upline type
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





// public function payment_detail()
// {
//     $user = auth()->user();

//     // ✅ 1. Admin - See all payments
//     if ($user->role === 'admin') {
//         $payments = Payment::orderBy('created_at', 'desc')->get();
//     }
//     // ✅ 2. Sponsor - See payments of referred members
//     elseif ($user->role === 'member') {
//         // ✅ Step 1: Current user's memberId
//         $myMemberId = $user->memberId;

//         // ✅ Step 2: Find all users who have this memberId as SponsorId
//         $referredMembers = User::where('SponsorId', $myMemberId)->pluck('memberId')->toArray();

//         // ✅ Step 3: Include self also (if he made own payment)
//         $referredMembers[] = $myMemberId;

//         // ✅ Step 4: Get payments of referred members + own
//         $payments = Payment::whereIn('member_id', $referredMembers)
//                     ->orderBy('created_at', 'desc')
//                     ->get();
//     }
//     else {
//         // ✅ Default fallback (only self payments)
//         $payments = Payment::where('member_id', $user->memberId)
//                     ->orderBy('created_at', 'desc')
//                     ->get();
//     }

//     return view('payment.payment_detail', compact('payments'));
// }


public function payment_detail()
{
    $user = auth()->user();

    // ✅ 1. Admin - See all payments
    if ($user->role === 'admin') {
        $payments = Payment::orderBy('created_at', 'desc')->get();
    }

    // ✅ 2. Member (who is sponsor) - See referred members' payments
    elseif ($user->role === 'member') {
        $myMemberId = $user->memberId;

        // Referred members by SponsorId
        $referredMemberIds = User::where('SponsorId', $myMemberId)->pluck('memberId')->toArray();

        // Include own memberId for own payment visibility
        $referredMemberIds[] = $myMemberId;

        $payments = Payment::whereIn('member_id', $referredMemberIds)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // ✅ Fallback: Other roles (if any)
    else {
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

    // ✅ Admin can approve OR Referral (Sponsor) of that member can approve
    $canApprove = false;

    if ($user->role === 'admin') {
        $canApprove = true;
    } elseif ($payment->referral_number === $user->memberId) {
        $canApprove = true;
    }

    if (!$canApprove) {
        return back()->with('error', 'Unauthorized action.');
    }

    // ✅ Set status for referred member
    $member = User::where('memberId', $payment->member_id)->first();
    if ($member) {
        $member->status = 'active';
        $member->save();
    }

    $payment->status = 'approved';
    $payment->save();

    return back()->with('success', 'Payment approved successfully!');
}



// public function payment_detail()
// {

//     // ✅ Admin can see all payments
//     $user = auth()->user();
//     if ($user->role === 'admin') {
//         $payments = Payment::orderBy('created_at', 'desc')->get();
//     } else {
//         // ✅ Member sees only their own payments (based on memberId)
//         $payments = Payment::where('member_id', $user->memberId)
//                     ->orderBy('created_at', 'desc')->get();
//     }

//     return view('payment.payment_detail', compact('payments'));
// }

// public function approve($id)
// {
//     $user = auth()->user();

//     // ✅ Only admin can approve
//     if ($user->role !== 'admin') {
//         return back()->with('error', 'Unauthorized action.');
//     }

//     $payment = Payment::findOrFail($id);

//     // ✅ Set member status to active
//     $member = User::where('memberId', $payment->member_id)->first();
//     if ($member) {
//         $member->status = 'active';
//         $member->save();
//     }

//     $user->status = 'approved';
//     $payment->save();

//     return back()->with('success', 'Payment approved successfully!');
// }










// public function store(Request $request)
// {
//     try {
//         $request->validate([
//             'member_id' => 'required|string|max:255',
//             'referral_number' => 'required|string|max:255',
//             'upi_number' => 'required|string|max:255',
//             'transaction_id' => 'required|string|max:255',
//             'amount' => 'required|numeric',
//             'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
//         ]);

//         // ✅ Screenshot Upload
//         $imagePath = null;
//         if ($request->hasFile('screenshot')) {
//             $image = $request->file('screenshot');
//             $imageName = time() . '_' . $image->getClientOriginalName();
//             $imagePath = $image->storeAs('screenshots', $imageName, 'public');
//         }

//         // ✅ Save to database
//         Payment::create([
//             'member_id' => $request->member_id,
//             'referral_number' => $request->referral_number,
//             'upi_number' => $request->upi_number,
//             'transaction_id' => $request->transaction_id,
//             'amount' => $request->amount,
//             'screenshot' => $imagePath,
//         ]);

//         return redirect()->route('payment.detail')->with('success', 'Payment submitted successfully!');

//     } catch (\Exception $e) {
//         return redirect()->back()->withInput()->with('error', 'Something went wrong while submitting payment. Please try again.');
//     }
// }


public function store(Request $request)
{
    try {
        // ✅ Step 1: Validate inputs available in Blade
        $request->validate([
            'memberId' => 'required|string|max:255',
            'SponsorId' => 'required|string|max:255',
            'transaction_id' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // ✅ Step 2: Get referral user from SponsorId (memberId of referral)
        $referral = User::where('memberId', $request->SponsorId)->first();

        if (!$referral) {
            return redirect()->back()->with('error', 'Referral user not found.');
        }

        // ✅ Step 3: Get referral’s KYC data
        $kyc = Kyc::where('user_id', $referral->id)->first();

        // ✅ Step 4: Upload screenshot
        $imagePath = null;
        if ($request->hasFile('screenshot')) {
            $image = $request->file('screenshot');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('screenshots', $imageName, 'public');
        }

        // ✅ Step 5: Save to DB
        Payment::create([
            'member_id'         => $request->memberId,
            'referral_number'   => $request->SponsorId,
            'upi_number'        => $referral->upi ?? null,
            'transaction_id'    => $request->transaction_id,
            'amount'            => $request->amount,

            'screenshot'        => $imagePath,

            // Extra optional KYC info
            'account_holder_name' => $kyc->account_holder_name ?? null,
            'account_number'      => $kyc->account_number ?? null,
            'ifsc_code'           => $kyc->ifsc_code ?? null,
            'bank_name'           => $kyc->bank_name ?? null,
        ]);

        return redirect()->route('payment.detail')->with('success', 'Payment submitted successfully!');

    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Something went wrong while submitting payment. Please try again.');
    }
}

// public function storeUplinePayment(Request $request)
// {
//     $request->validate([
//         'memberId' => 'required|string',
//         'uplineId' => 'required|string',
//         'transaction_id' => 'required|string|max:255',
//         'amount' => 'required|numeric',
//         'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
//     ]);

//     $upline = User::where('memberId', $request->uplineId)->first();
//     $kyc = Kyc::where('user_id', $upline->id ?? null)->first();

//     if (!$upline) {
//         return back()->with('error', 'Upline not found.');
//     }

//     $imagePath = null;
//     if ($request->hasFile('screenshot')) {
//         $image = $request->file('screenshot');
//         $imageName = time() . '_' . $image->getClientOriginalName();
//         $imagePath = $image->storeAs('screenshots', $imageName, 'public');
//     }

//     Payment::create([
//         'member_id'         => $request->memberId,
//         'referral_number'   => $request->uplineId,  // Now this is upline
//         'upi_number'        => $upline->upi ?? null,
//         'transaction_id'    => $request->transaction_id,
//         'amount'            => $request->amount,
//         'screenshot'        => $imagePath,
//         'type'        => 'upline',
//         'account_holder_name' => $kyc->account_holder_name ?? null,
//         'account_number'      => $kyc->account_number ?? null,
//         'ifsc_code'           => $kyc->ifsc_code ?? null,
//         'bank_name'           => $kyc->bank_name ?? null,
//         'type' => 'upline' // optional: if you want to differentiate
//     ]);

//     return redirect()->route('payment.detail')->with('success', 'Upline Payment submitted successfully!');
// }
public function storeUplinePayment(Request $request)
{
    $request->validate([
        'memberId' => 'required|string',
        'uplineId' => 'required|string',
        'transaction_id' => 'required|string|max:255',
        'amount' => 'required|numeric',
        'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // ✅ Find upline user
    $upline = User::where('memberId', $request->uplineId)->first();
    if (!$upline) {
        return back()->with('error', 'Upline not found.');
    }

    // ✅ Fetch KYC info
    $kyc = Kyc::where('user_id', $upline->id)->first();

    // ✅ Upload Screenshot
    $imagePath = null;
    if ($request->hasFile('screenshot')) {
        $image = $request->file('screenshot');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $imagePath = $image->storeAs('screenshots', $imageName, 'public');
    }

    // ✅ Save Payment
    Payment::create([
        'member_id'            => $request->memberId,
        'referral_number'      => $request->uplineId,
        'upi_number'           => $upline->upi ?? null,
        'transaction_id'       => $request->transaction_id,
        'amount'               => $request->amount,
        'screenshot'           => $imagePath,
        'type'                 => 'upline', // Mark as upline payment

        // Optional KYC
        'account_holder_name'  => $kyc->account_holder_name ?? null,
        'account_number'       => $kyc->account_number ?? null,
        'ifsc_code'            => $kyc->ifsc_code ?? null,
        'bank_name'            => $kyc->bank_name ?? null,
    ]);

    return redirect()->route('payment.detail', ['type' => 'upline'])
        ->with('success', 'Upline Payment submitted successfully!');
}



//     public function store(Request $request)
//     {
//         $request->validate([
//             'member_id' => 'required|string|max:255',
//             'referral_number' => 'required|string|max:255',
//             'upi_number' => 'required|string|max:255',
//             'transaction_id' => 'required|string|max:255',
//             'amount' => 'required|numeric',
//             'screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
//         ]);

//         // ✅ Screenshot Upload
//         $imagePath = null;
//         if ($request->hasFile('screenshot')) {
//             $image = $request->file('screenshot');
//             $imageName = time() . '_' . $image->getClientOriginalName();
//             $imagePath = $image->storeAs('screenshots', $imageName, 'public');
//         }

//         // ✅ Save to database
//         Payment::create([
//             'member_id' => $request->member_id,
//             'referral_number' => $request->referral_number,
//             'upi_number' => $request->upi_number,
//             'transaction_id' => $request->transaction_id,
//             'amount' => $request->amount,
//             'screenshot' => $imagePath,
//         ]);

//         return redirect()->route('payment.detail')->with('success', 'Payment submitted successfully!');
//     }



}
