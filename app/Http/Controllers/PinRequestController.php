<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PinRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\Epin;


class PinRequestController extends Controller
{
    // Show form
    public function create()
    {
        return view('pin_request.pin_request_form');
    }

    // Store request
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        PinRequest::create([
            'member_id' => $request->member_id,
            'name' => $request->name,
            'quantity' => $request->quantity,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'PIN Request submitted successfully!');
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


// public function sendPins(Request $request, $id)
// {
//     $request->validate([
//         'epins' => 'required|string'
//     ]);

//     $pinRequest = PinRequest::findOrFail($id);

//     // Split each PIN
//     $epins = preg_split("/\r\n|\n|\r/", $request->epins);

//     $success = [];
//     $alreadyExists = [];
//     $usedPins = [];

//     foreach ($epins as $epinCode) {
//         $epinCode = trim($epinCode);

//         if ($epinCode) {
//             $existingPin = Epin::where('epin_number', $epinCode)->first();

//             if ($existingPin) {
//                 if ($existingPin->status == 'un-used') {
//                     $usedPins[] = $epinCode; // Already exists & un-used → no need to insert again
//                 } else {
//                     $alreadyExists[] = $epinCode; // Already exists but used
//                 }
//             } else {
//                 // Not exists → create new
//                 Epin::create([
//                     'epin_number' => $epinCode,
//                     'price' => 51,
//                     'status' => 'un-used',
//                     'user_id' => $pinRequest->member_id,
//                     'memberId' => $pinRequest->member_id,
//                 ]);

//                 $success[] = $epinCode;
//             }
//         }
//     }

//     $pinRequest->status = 'sent';
//     $pinRequest->save();

//     // 📢 Build status message
//     $message = '';

//     if (!empty($success)) {
//         $message .= "✅ Sent: " . implode(', ', $success);
//     }

//     if (!empty($usedPins)) {
//         $message .= "⚠️ Already exists " . implode(', ', $usedPins);
//     }

//     if (!empty($alreadyExists)) {
//         $message .= "❌ Already used: " . implode(', ', $alreadyExists);
//     }

//     return redirect()->back()->with('success', $message);
// }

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
