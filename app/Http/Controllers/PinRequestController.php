<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PinRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Epin;


class PinRequestController extends Controller
{
    // Show form
    public function create()
    {
        return view('pin_request.pin_request_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'amount' => 'nullable|numeric',
            'transaction_id' => 'nullable|string|max:255',
            'screenshot' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // ✅ This was missing
            'message' => 'nullable|string|max:1000',
        ]);

        $filePath = null;

        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // ✅ Save in storage/app/public/screenshots
            $file->storeAs('public/screenshots', $fileName);

            // ✅ Store relative path in DB
            $filePath = 'screenshots/' . $fileName;
        }

        PinRequest::create([
            'member_id'      => $request->member_id,
            'name'           => $request->name,
            'quantity'       => $request->quantity,
            'amount'         => $request->amount,
            'transaction_id' => $request->transaction_id,
            'screenshot'     => $filePath, // ✅ relative path
            'message'        => $request->message,
            'status'         => 'pending',
        ]);

        return redirect()->route('pin.transaction.index')->with('success', 'PIN request submitted successfully!');
    }


    public function index()
    {
        // ✅ Get all requests, including 'pending' and 'sent'
        $requests = PinRequest::orderBy('created_at', 'desc')->get();
        return view('admin.pin_request_list', compact('requests'));
    }

    // Show form to send PIN
    public function showSendForm($id)
    {
        $request = PinRequest::findOrFail($id);
        return view('admin.pin_send_form', compact('request'));
    }



    public function myReceivedPins()
    {
        $userId = Auth::user()->memberId;

        $pins = Epin::where('user_id', $userId)->latest()->get();

        return view('pin_request.received_pins', compact('pins'));
    }





    public function history()
    {
        $pins = Epin::whereNotNull('user_id')->orderBy('created_at', 'desc')->get();
        return view('admin.pin_send_history', compact('pins'));
    }

    public function reject($id)
    {
        $request = PinRequest::findOrFail($id);

        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $request->status = 'rejected';
        $request->save();

        return redirect()->back()->with('success', 'PIN request rejected successfully.');
    }
    // public function accept($id)
    // {
    //     return 'hello ';
    //     $request = PinRequest::findOrFail($id);

    //     // Check if already processed
    //     if ($request->status !== 'pending') {
    //         return redirect()->back()->with('error', 'This request has already been processed.');
    //     }

    //     // ✅ Approve request
    //     $request->status = 'approved';
    //     $request->save();

    //     return redirect()->back()->with('success', 'PIN request approved successfully.');
    // }



    // public function accept($id)
    // {
    //     // 1. Request find karo
    //     $setRequest = PinRequest::findOrFail($id);

    //     // 2. Status update karo
    //     $setRequest->status = 'approved';
    //     $setRequest->save();

    //     // 3. User ko find karo using memberId
    //     $user = User::where('memberId', $setRequest->member_id)->first();

    //     if ($user) {
    //         // 4. Quantity add kar do
    //         $user->quantity += $setRequest->quantity;
    //         $user->save();
    //     }

    //     return redirect()->back()->with('success', 'Request approved and quantity updated successfully.');
    // }




    public function accept($id)
    {
        $setRequest = PinRequest::findOrFail($id);

        if ($setRequest->status === 'approved') {
            return redirect()->back()->with('info', 'Request already approved.');
        }

        $setRequest->status = 'approved';
        $setRequest->save();

        $user = User::where('memberId', $setRequest->member_id)->first();
        if ($user) {
            $user->quantity = ($user->quantity ?? 0) + $setRequest->quantity;
            $user->save();
        }

        return redirect()->back()->with('success', 'Request approved and quantity updated successfully.');
    }

    public function sendPins(Request $request, $id)
    {
        $pinRequest = PinRequest::findOrFail($id);
        $user = User::where('memberId', $pinRequest->member_id)->first();

        if (!$user) {
            return back()->with('error', 'Member not found.');
        }

        $request->validate([
            'epins' => 'required|string',
        ]);

        $codes = collect(preg_split('/\r\n|\r|\n/', $request->epins))
            ->map(fn ($code) => strtoupper(trim($code)))
            ->filter()
            ->unique()
            ->values();

        if ($codes->isEmpty()) {
            return back()->with('error', 'Please enter at least one PIN.');
        }

        $created = 0;
        foreach ($codes as $code) {
            if (Epin::where('epin_number', $code)->exists()) {
                continue;
            }

            Epin::create([
                'epin_number' => $code,
                'price' => 20,
                'status' => 'un-used',
                'user_id' => $user->memberId,
                'memberId' => $user->memberId,
            ]);
            $created++;
        }

        if ($pinRequest->status !== 'approved') {
            $pinRequest->status = 'approved';
            $pinRequest->save();
        }

        $user->quantity = ($user->quantity ?? 0) + $created;
        $user->save();

        return redirect()->route('admin.pin.request.list')
            ->with('success', $created . ' PIN(s) sent to ' . $user->memberId . '.');
    }

}
