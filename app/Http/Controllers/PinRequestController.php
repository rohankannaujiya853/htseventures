<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PinRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Epin;


class PinRequestController extends Controller
{
    // Show form
    public function create()
    {
        return view('pin_request.pin_request_form');
    }

//     public function store(Request $request)
// {
//     $request->validate([
//         'member_id' => 'required',
//         'quantity' => 'required|integer|min:1',
//     ]);

//     // Save to DB (example)
//     \App\Models\PinRequest::create([
//         'member_id' => $request->member_id,
//         'name' => $request->name,
//         'quantity' => $request->quantity,
//         'message' => $request->message,
//     ]);

//     return redirect()->back()->with('success', 'PIN request submitted successfully!');
// }

// public function store(Request $request)
// {
//     $request->validate([
//         'member_id' => 'required',
//         'quantity' => 'required|integer|min:1',
//         'amount' => 'nullable|numeric',
//         'transaction_id' => 'nullable|string|max:255',
//         'screenshot' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
//     ]);

//    $fileName = null;

//     if ($request->hasFile('screenshot')) {
//         $file = $request->file('screenshot');
//         $fileName = time() . '_' . $file->getClientOriginalName();

//         // ✅ Save file in storage/app/public/screenshots
//         $file->storeAs('public/screenshots', $fileName);
//     }

//     PinRequest::create([
//         'member_id' => $request->member_id,
//         'name' => $request->name,
//         'quantity' => $request->quantity,
//         'amount' => $request->amount,
//         'transaction_id' => $request->transaction_id,
//         'screenshot' => $fileName,
//         'message' => $request->message,
//         'status' => 'pending',
//     ]);

//     return redirect()->back()->with('success', 'PIN request submitted successfully!');
// }




// public function store(Request $request)
// {
//     // return $request->all();
//     $request->validate([
//         'member_id' => 'required',
//         'name' => 'required|string|max:255',
//         'quantity' => 'required|integer|min:1',
//         'amount' => 'nullable|numeric',
//         'transaction_id' => 'nullable|string|max:255',
        
//         'message' => 'nullable|string|max:1000',
//     ]);

//     $filePath = null;

  

//     if ($request->hasFile('screenshot')) {
//         $file = $request->file('screenshot');
//         $fileName = time() . '_' . $file->getClientOriginalName();

//         // ✅ Save to storage/app/public/screenshots and keep full relative path
//         $filePath = 'screenshots/' . $fileName;
//         $file->storeAs('public/screenshots', $fileName);
//     }
//     //   dd($filePath);

//     PinRequest::create([
//         'member_id'      => $request->member_id,
//         'name'           => $request->name,
//         'quantity'       => $request->quantity,
//         'amount'         => $request->amount,
//         'transaction_id' => $request->transaction_id,
//         'screenshot'     => $filePath,  // ✅ folder ke sath path store
//         'message'        => $request->message,
//         'status'         => 'pending',
//     ]);

//     return redirect()->back()->with('success', 'PIN request submitted successfully!');
// }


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

    return redirect()->back()->with('success', 'PIN request submitted successfully!');
}


// public function store(Request $request)
// {
//     $request->validate([
//         'member_id'      => 'required',
//         'name'           => 'required|string|max:255',
//         'quantity'       => 'required|integer|min:1',
//         'amount'         => 'nullable|numeric',
//         'transaction_id' => 'nullable|string|max:255',
//         'screenshot'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
//         'message'        => 'nullable|string|max:1000',
//     ]);

//     $fileName = null;

//     if ($request->hasFile('screenshot')) {
//         $file = $request->file('screenshot');

//         // ✅ Remove space from filename
//         $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());

//         // ✅ Store in storage/app/public/screenshots
//         $file->storeAs('public/screenshots', $fileName);
//     }

//     PinRequest::create([
//         'member_id'      => $request->member_id,
//         'name'           => $request->name,
//         'quantity'       => $request->quantity,
//         'amount'         => $request->amount,
//         'transaction_id' => $request->transaction_id,
//         'screenshot'     => $fileName,  // ✅ Sirf filename store kar rahe
//         'message'        => $request->message,
//         'status'         => 'pending',
//     ]);

//     return redirect()->back()->with('success', 'PIN request submitted successfully!');
// }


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

//recive pin

  public function myReceivedPins()
    {
        $userId = Auth::user()->memberId;

        $pins = Epin::where('user_id', $userId)->latest()->get();

        return view('pin_request.received_pins', compact('pins'));
    }



// View History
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


}
