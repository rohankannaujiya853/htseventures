<?php

namespace App\Http\Controllers;

use App\Models\Kyc;
use App\Models\User;
use Illuminate\Http\Request;

class KycController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $status = $request->query('status', 'all');
            if (!in_array($status, ['all', 'pending', 'complete'], true)) {
                $status = 'all';
            }

            $q = trim((string) $request->query('q', ''));
            $members = User::with('kyc')
                ->where('role', 'member')
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($inner) use ($q) {
                        $inner->where('name', 'like', "%{$q}%")
                            ->orWhere('memberId', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                    });
                })
                ->orderBy('name')
                ->get();

            if ($status === 'pending') {
                $members = $members->filter(fn (User $member) => !$member->kyc || !$member->kyc->isComplete())->values();
            } elseif ($status === 'complete') {
                $members = $members->filter(fn (User $member) => $member->kyc && $member->kyc->isComplete())->values();
            }

            $counts = [
                'pending' => User::pendingKyc()->count(),
                'complete' => User::where('role', 'member')->whereHas('kyc', fn ($kyc) => $kyc->complete())->count(),
            ];

            return view('kyc.admin_index', compact('members', 'status', 'q', 'counts'));
        }

        $kyc = Kyc::where('user_id', $user->id)->first();

        return view('kyc.index', compact('user', 'kyc'));
    }

    public function edit()
    {
        $user = auth()->user();
        $kyc = Kyc::where('user_id', $user->id)->first();

        return view('kyc.edit', compact('user', 'kyc'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $this->validatedKyc($request);

        Kyc::updateOrCreate(['user_id' => $user->id], $data);

        $user->country = $request->input('country');
        $user->upi = $request->input('upi');
        $user->save();

        return redirect()->route('kyc.index')->with('success', 'KYC updated successfully!');
    }

    private function validatedKyc(Request $request): array
    {
        $request->merge(Kyc::normalize($request->all()));
        $request->validate(array_merge(Kyc::rules(), [
            'country' => 'nullable|string|max:100',
            'upi' => 'nullable|string|max:100',
        ]), Kyc::messages());

        return Kyc::normalize($request->all());
    }
}
