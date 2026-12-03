<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Epin;
use App\Models\PinRequest;


class EpinController extends Controller
{

    public function getMemberName(Request $request)
    {
        return view('pin_request.pin_request_form');

    }

    public function viewByUser($userId)
    {
        // Get user by memberId or id
        $user = User::where('memberId', $userId)->orWhere('id', $userId)->first();
        $requests = PinRequest::all();

        // सिर्फ approved quantity का sum निकाल कर blade को भेज दो
        $approvedSets = $requests->where('status', 'approved')->sum('quantity');

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Get all pin requests for this user
        $pinRequests = Epin::where('user_id', $user->id)
                        ->orWhere('user_id', $user->memberId)
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Count statistics
        $totalRequests = $pinRequests->count();
        $pendingRequests = $pinRequests->where('status', 'pending')->count();
        $approvedRequests = $pinRequests->where('status', 'approved')->count();
        $rejectedRequests = $pinRequests->where('status', 'rejected')->count();

        // Count transferred pins where TransferID == sender memberId
        $totalTransferred = Epin::where('TransferID', $user->memberId)->count();

        return view('E-PIN.epin_view', compact(
            'pinRequests',
            'user',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'totalTransferred',
            'approvedSets'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|string|exists:users,memberId',
            'quantity' => 'required|integer|min:1|max:100',
            'price' => 'nullable|numeric|min:0',
        ]);

        $user = User::where('memberId', $request->member_id)->firstOrFail();
        $price = (int) ($request->price ?? 20);
        $created = 0;

        for ($i = 0; $i < $request->quantity; $i++) {
            Epin::create([
                'epin_number' => $this->generateEpinNumber(),
                'price' => $price,
                'status' => 'un-used',
                'user_id' => $user->memberId,
                'memberId' => $user->memberId,
            ]);
            $created++;
        }

        $user->quantity = ($user->quantity ?? 0) + $created;
        $user->save();

        return back()->with('success', $created . ' E-PIN(s) generated successfully.');
    }

    public function edit($userId)
    {
        $user = User::where('memberId', $userId)->orWhere('id', $userId)->firstOrFail();
        $availablePins = Epin::where('user_id', $user->memberId)
            ->where('status', 'un-used')
            ->count();

        return view('E-PIN.epin_transfer_edit', [
            'userId' => $user->memberId,
            'availablePins' => $availablePins,
        ]);
    }

    public function update(Request $request, $userId)
    {
        $request->validate([
            'receiver_id' => 'required|string|exists:users,memberId',
            'transfer_count' => 'required|integer|min:1',
        ]);

        $sender = User::where('memberId', $userId)->orWhere('id', $userId)->firstOrFail();
        $receiver = User::where('memberId', $request->receiver_id)->firstOrFail();

        if ($sender->memberId === $receiver->memberId) {
            return back()->with('error', 'Cannot transfer pins to yourself.');
        }

        $pins = Epin::where('user_id', $sender->memberId)
            ->where('status', 'un-used')
            ->limit($request->transfer_count)
            ->get();

        if ($pins->count() < $request->transfer_count) {
            return back()->with('error', 'Not enough unused PINs available.');
        }

        foreach ($pins as $pin) {
            $pin->update([
                'user_id' => $receiver->memberId,
                'memberId' => $receiver->memberId,
                'TransferID' => $sender->memberId,
            ]);
        }

        $count = $pins->count();
        $sender->quantity = max(0, ($sender->quantity ?? 0) - $count);
        $sender->save();
        $receiver->quantity = ($receiver->quantity ?? 0) + $count;
        $receiver->save();

        return redirect()->route('pin.transaction.index')->with('success', $count . ' PIN(s) transferred successfully.');
    }

    private function generateEpinNumber(): string
    {
        do {
            $number = 'HTSE' . strtoupper(substr(bin2hex(random_bytes(6)), 0, 12));
        } while (Epin::where('epin_number', $number)->exists());

        return $number;
    }



    public function index2()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login.index')->with('error', 'Please login to access this page.');
        }

        // अगर admin है तो सभी requests देखेगा
        if ($user->role === 'admin') {
            $requests = PinRequest::orderBy('created_at', 'desc')->get();
            $users = User::all();
        }
        // अगर student है तो सिर्फ अपनी ही request देखेगा
        else {
            $requests = PinRequest::where('member_id', $user->memberId)
                                ->orderBy('created_at', 'desc')
                                ->get();
            $users = collect([$user]);
        }

        // ✅ कुछ totals निकाल लेते हैं
        $totalRequests = $requests->count();
        $totalAmount   = $requests->sum('amount');
        $totalSets     = $requests->sum('quantity');

        return view('E-PIN.epin_member_view', [
            'requests'     => $requests,
            'users'        => $users,
            'totalRequests'=> $totalRequests,
            'totalAmount'  => $totalAmount,
            'totalSets'    => $totalSets,
        ]);
    }







}










