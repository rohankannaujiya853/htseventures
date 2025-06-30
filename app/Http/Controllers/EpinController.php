<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\Epin;

class EpinController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Logged-in user (optional use)
        return view('E-PIN.e-pin', compact('user'));
    }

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
        // Validate the request
        $request->validate([
            'epins' => 'required|array',
            'epins.*.epin_number' => 'required|string',
            'epins.*.price' => 'required|numeric',
            'epins.*.status' => 'required|string',
            'epins.*.memberId' => 'required|string',
        ]);

        $epins = $request->input('epins', []);
        $savedCount = 0;

        foreach ($epins as $epin) {
            // Check if e-pin already exists
            $existingEpin = Epin::where('epin_number', $epin['epin_number'])->first();

            if (!$existingEpin) {
                Epin::create([
                    'epin_number' => $epin['epin_number'],
                    'price' => (int) $epin['price'],
                    'status' => $epin['status'], // Store as string, not boolean
                    'user_id' => $epin['memberId'],
                    // 'total_pin' => $epin['total_pin'],
                    // 'total_pin_used' => $epin['total_pin_used'],
                    'memberId' => $epin['memberId'],

                ]);
                $savedCount++;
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



    //  public function index2()
    // {
    //     $user = User::all();
    //    $epin = Epin::latest()->get();
    //     return view('E-PIN.epin_member_view', compact('epin','user'));
    // }





    //  public function index2()
    // {
    //     $users = User::all();       // All users
    //     $epins = Epin::latest()->get(); // All E-PIN records

    //     return view('E-PIN.epin_member_view', compact('epins', 'users'));
    // }

    public function index2()
{
    $epins = Epin::all();
    $users = User::all();

    // Group epins by user_id
    $grouped = $epins->groupBy('user_id')->map(function ($group) {
        return [
            'user_id' => $group->first()->user_id,
            'total_pin' => $group->count(),
            'price' => $group->sum('price'),
            'created_at' => $group->sortByDesc('created_at')->first()->created_at,
            // 'remark' => $group->last()->remark ?? null,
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








// public function editTransfer($user_id)
// {
//     $epins = Epin::where('user_id', $user_id)->where('status', 'un-used')->get();
//     $availableCount = $epins->count();
//     return view('E-PIN.epin_transfer_edit', compact('user_id', 'availableCount'));
// }

// public function updateTransfer(Request $request, $user_id)
// {
//     $request->validate([
//         'receiver_id' => 'required|string',
//         'transfer_count' => 'required|integer|min:1',
//         'admin_remark' => 'required|string',
//     ]);

//     $senderEpins = Epin::where('user_id', $user_id)
//                     ->where('status', 'un-used')
//                     ->take($request->transfer_count)
//                     ->get();

//     if ($senderEpins->count() < $request->transfer_count) {
//         return back()->with('error', 'Not enough un-used pins available.');
//     }

//     foreach ($senderEpins as $epin) {
//         $epin->update([
//             'user_id' => $request->receiver_id,
//             'remark' => $request->admin_remark,
//         ]);
//     }

//     return redirect()->route('pin.transaction.index')->with('success', 'Pins transferred successfully!');
// }



