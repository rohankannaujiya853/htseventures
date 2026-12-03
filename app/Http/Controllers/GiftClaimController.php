<?php

namespace App\Http\Controllers;

use App\Models\GiftClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GiftClaimController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $claims = GiftClaim::where('user_id', $user->id)->orderBy('level')->get();

        return view('benefits.gift_index', compact('claims'));
    }

    public function updateShipping(Request $request, $id)
    {
        $user = Auth::user();
        $claim = GiftClaim::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'shipping_address' => 'required|string|max:1000',
        ]);

        $claim->update([
            'shipping_address' => $request->shipping_address,
            'status' => $claim->status === 'pending' ? 'address_submitted' : $claim->status,
        ]);

        return back()->with('success', 'Shipping address saved.');
    }

    public function adminIndex()
    {
        $this->ensureAdmin();
        $claims = GiftClaim::with('user')->orderByDesc('id')->paginate(30);

        return view('benefits.gift_admin', compact('claims'));
    }

    public function adminDispatch(Request $request, $id)
    {
        $this->ensureAdmin();
        $claim = GiftClaim::findOrFail($id);

        $claim->update([
            'status' => 'dispatched',
            'dispatched_at' => now(),
            'admin_remark' => $request->input('admin_remark'),
        ]);

        return back()->with('success', 'Gift marked as dispatched.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}