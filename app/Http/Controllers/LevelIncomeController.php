<?php

namespace App\Http\Controllers;

use App\Models\LevelIncome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LevelIncomeController extends Controller
{
    private function ensureAdmin()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $levels = LevelIncome::orderBy('level')->get();

        return view('repurchase.rates', compact('levels'));
    }

    public function edit($id)
    {
        $this->ensureAdmin();

        $level = LevelIncome::findOrFail($id);

        return view('repurchase.rate_edit', compact('level'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $level = LevelIncome::findOrFail($id);

        $request->validate([
            'repurchase_income' => 'required|string|max:20',
            'referral_bonus' => 'nullable|numeric',
            'perform_bonus' => 'nullable|numeric',
            'scholar_bonus' => 'nullable|numeric',
            'magic_bonus' => 'nullable|string|max:100',
            'sister_spot_bonus' => 'nullable|numeric',
            'medical_fund_bonus' => 'nullable|string|max:100',
            'members' => 'nullable|numeric',
        ]);

        $level->update([
            'repurchase_income' => $request->repurchase_income,
            'referral_bonus' => $request->referral_bonus,
            'perform_bonus' => $request->perform_bonus,
            'scholar_bonus' => $request->scholar_bonus,
            'magic_bonus' => $request->magic_bonus,
            'sister_spot_bonus' => $request->sister_spot_bonus,
            'medical_fund_bonus' => $request->medical_fund_bonus,
            'members' => $request->members ?? $level->members,
        ]);

        return redirect()->route('repurchase.rates')->with('success', 'Level income updated successfully.');
    }
}
