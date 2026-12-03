<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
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
        if (Auth::user()->role === 'admin') {
            $donations = Donation::with('user')->latest()->get(); // all members
        } else {
            $donations = Donation::where('user_id', Auth::id())->latest()->get(); // only self
        }

    

        return view('donations.index', compact('donations'));
    }
}
