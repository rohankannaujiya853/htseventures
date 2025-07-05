<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Models\User;
use App\Models\Epin;
use App\Models\PinRequest;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Log;


class EpinController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Logged-in user (optional use)
        return view('E-PIN.e-pin', compact('user'));
    }
//     public function index()
// {
//     $authUser = Auth::user();

//     // dd($authUser);

//     // 🔐 Admin के लिए सभी users भेजो (dropdown/select में इस्तेमाल कर सकते हो)
//     if ($authUser->role === 'admin') {
//         $allUsers = User::all(); // सभी members
//         return view('E-PIN.e-pin', compact('authUser', 'allUsers'));
//     }

//     // 🔐 Member के लिए सिर्फ खुद का data
//     return view('E-PIN.e-pin', compact('authUser'));
// }

    // public function getMemberName($memberId)
    // {
    //     $user = User::where('memberId',$memberId)->get();
    //     return response()->json([
    //         'name' => $user ? $user->name : null
    //     ]);
    // }


   
public function store(Request $request)
{
    try {
        // ✅ Validate the request
        $request->validate([
            'epins' => 'required|array',
            'epins.*.epin_number' => 'required|string',
            'epins.*.price' => 'required|numeric',
            'epins.*.status' => 'required|string',
            'epins.*.memberId' => 'required|string',
        ]);

        $epins = $request->input('epins', []);
        $savedCount = 0;
        $memberId = null;

        foreach ($epins as $epin) {
            // Store memberId for status update
            $memberId = $epin['memberId'];

            // ✅ Check if e-pin already exists
            $existingEpin = Epin::where('epin_number', $epin['epin_number'])->first();

            if (!$existingEpin) {
                Epin::create([
                    'epin_number' => $epin['epin_number'],
                    'price' => (int) $epin['price'],
                    'status' => $epin['status'],
                    'user_id' => $epin['memberId'],
                    'memberId' => $epin['memberId'],
                ]);
                $savedCount++;
            }
        }

        // ✅ After saving all E-PINs, update the related pin request status
        if ($memberId) {
            $latestRequest = PinRequest::where('member_id', $memberId)
                ->where('status', 'pending')
                ->latest()
                ->first();

            if ($latestRequest) {
                $latestRequest->status = 'sent';
                $latestRequest->save();
            }
        }

        return response()->json([
            'message' => "Successfully saved {$savedCount} E-PINs!",
            'saved_count' => $savedCount,
            'total_count' => count($epins)
        ]);

    } catch (ValidationException $e) {
        return response()->json([
            'message' => 'Validation failed!',
            'errors' => $e->errors()
        ], 422);

    } catch (Exception $e) {
        Log::error('E-PIN Store Error: ' . $e->getMessage());

        return response()->json([
            'message' => 'Error occurred while saving E-PINs!',
            'error' => $e->getMessage()
        ], 500);
    }
}





    public function getMemberName(Request $request)
{
    $memberId = trim($request->memberId); // safety

    if (!$memberId) {
        return response()->json(['status' => 'error', 'message' => 'Empty Member ID']);
    }

    $user = User::where('memberId', $memberId)->first();

    if ($user) {
        return response()->json(['status' => 'success', 'name' => $user->name]);
    } else {
        return response()->json(['status' => 'error', 'message' => 'Member not found']);
    }
}



//  public function index1()
//     {
//         $epins = Epin::latest()->get();
//         return view('E-PIN.epin_view', compact('epins'));
//     }

// EpinController.php


public function viewByUser($userId)
{
    $epins = Epin::where('user_id', $userId)->get();
    return view('E-PIN.epin_view', compact('epins'));
}







//     public function index2()
// {
//     $epins = Epin::all();
//     $users = User::all();

//     // Group epins by user_id
//     $grouped = $epins->groupBy('user_id')->map(function ($group) {
//         return [
//             'user_id' => $group->first()->user_id,
//             'total_pin' => $group->count(),
//             'price' => $group->sum('price'),
//             'created_at' => $group->sortByDesc('created_at')->first()->created_at,
//             // 'remark' => $group->last()->remark ?? null,
//             'used_count' => $group->where('status', 'used')->count(),
//             'unused_count' => $group->where('status', 'un-used')->count(),
//             'flushed_count' => $group->where('status', 'flushed')->count(),
//             'transferred_count' => $group->where('status', 'transferred')->count(),
//         ];
//     });

//     return view('E-PIN.epin_member_view', [
//         'epins' => $grouped,
//         'users' => $users
//     ]);
// }





public function index2()
{
    $authUser = Auth::user();

    // dd($authUser->memberId);

    if ($authUser->role === 'admin') {
        // 🔐 Admin: सभी users का data
        $epins = Epin::all();
        $users = User::all();
    } else {
        // 👤 Member: सिर्फ अपना data
        $epins = Epin::where('user_id', $authUser->memberId)->get();
        $users = collect([$authUser]); // सिर्फ current user का info
    }

    // Group epins by user_id
    $grouped = $epins->groupBy('user_id')->map(function ($group) {
        return [
            'user_id' => $group->first()->user_id,
            'total_pin' => $group->count(),
            'price' => $group->sum('price'),
            'created_at' => $group->sortByDesc('created_at')->first()->created_at,
            'used_count' => $group->where('status', 'used')->count(),
            'unused_count' => $group->where('status', 'un-used')->count(),
            'flushed_count' => $group->where('status', 'flushed')->count(),
            'transferred_count' => $group->where('status', 'transferred')->count(),
        ];
    });

    return view('E-PIN.epin_member_view', [
        'epins' => $grouped,
        'users' => $users
    ]);
}




public function edit($userId)
{
    $availablePins = Epin::where('user_id', $userId)->where('status', 'un-used')->count();
    return view('E-PIN.epin_transfer_edit', compact('userId', 'availablePins'));
}

public function update(Request $request, $userId)
{
    $request->validate([
        'receiver_id' => 'required|exists:epins,user_id', // check existence in users table
        'transfer_count' => 'required|integer|min:1',
        // 'admin_remark' => 'required|string|max:255',
    ]);

    $count = $request->transfer_count;
    $receiverId = $request->receiver_id;

    // Get available un-used pins of current user
    $availablePins = Epin::where('user_id', $userId)
        ->where('status', 'un-used')
        ->limit($count)
        ->get();

    if ($availablePins->count() < $count) {
        return back()->with('error', 'Not enough un-used E-PINs to transfer.');
    }

    // Transfer pins to receiver
    foreach ($availablePins as $pin) {
        $pin->user_id = $receiverId;
        $pin->memberId = $receiverId;
        $pin->save();
    }

    return redirect()->route('pin.transaction.index')->with('success', 'E-PINs transferred successfully!');
}


}










