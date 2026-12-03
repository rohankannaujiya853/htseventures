<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\MarriageFundContribution;
use App\Models\MarriageFundPool;
use App\Models\MedicalClaim;
use App\Models\SisterSpotClaim;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    // Show donation form
    public function create()
    {
        return view('donations.create');
    }

    // Store donation
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('donations', 'public');
        }

        Donation::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'amount' => $request->amount,
            'image' => $imagePath,
        ]);

        return redirect()->route('donations.index')->with('success', 'Donation submitted successfully!');
    }

    // Show donation list
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        if ($isAdmin) {
            $donations = Donation::with('user')->latest()->get();
        } else {
            $donations = Donation::with('user')->where('user_id', $user->id)->latest()->get();
        }

        $open = $user->status === 'active' || $isAdmin;
        $funds = [
            [
                'title' => 'Indian Army Fund',
                'text' => 'QR donation, slip ke saath',
                'value' => '₹' . number_format($isAdmin ? Donation::sum('amount') : $donations->sum('amount')),
                'note' => $donations->count() . ' on this list',
                'url' => route('donations.create'),
                'action' => 'Donate',
            ],
            [
                'title' => 'Marriage Fund',
                'text' => '₹45 har nayi ID se',
                'value' => '₹' . number_format($isAdmin
                    ? MarriageFundPool::sum('total_amount')
                    : MarriageFundContribution::where('user_id', $user->id)->sum('amount')),
                'note' => $isAdmin ? MarriageFundPool::sum('contribution_count') . ' IDs' : 'Your pool share',
                'url' => $isAdmin ? route('marriage.admin') : ($open ? route('marriage.index') : route('payment.form')),
                'action' => 'Open',
            ],
            [
                'title' => 'Sister Support Fund',
                'text' => 'Sister spot claims',
                'value' => (string) ($isAdmin
                    ? SisterSpotClaim::count()
                    : SisterSpotClaim::where('user_id', $user->id)->count()),
                'note' => 'Claims',
                'url' => $isAdmin ? route('sister_spot.admin') : ($open ? route('sister_spot.index') : route('payment.form')),
                'action' => 'Open',
            ],
            [
                'title' => 'Medical Fund',
                'text' => 'Level 7 se medical claim',
                'value' => (string) ($isAdmin
                    ? MedicalClaim::count()
                    : MedicalClaim::where('user_id', $user->id)->count()),
                'note' => 'Claims',
                'url' => $isAdmin ? route('medical.admin') : ($open ? route('medical.index') : route('payment.form')),
                'action' => 'Open',
            ],
        ];

        return view('donations.index', compact('donations', 'funds'));
    }
}
