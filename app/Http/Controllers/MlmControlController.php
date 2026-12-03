<?php

namespace App\Http\Controllers;

use App\Models\LevelIncome;
use App\Models\PlanSetting;
use App\Services\PlanConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MlmControlController extends Controller
{
    public function plan()
    {
        $this->ensureAdmin();

        return view('admin.plan', [
            'settings' => PlanSetting::orderBy('group_name')->orderBy('id')->get(),
            'packages' => PlanConfig::packages(),
            'levels' => LevelIncome::orderBy('level')->get(),
        ]);
    }

    public function edit()
    {
        $this->ensureAdmin();

        return view('admin.mlm_control', [
            'settings' => PlanSetting::where('key', '!=', 'packages')->orderBy('id')->get(),
            'packages' => PlanConfig::packages(),
            'levels' => LevelIncome::orderBy('level')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'settings' => 'required|array',
            'settings.min_withdrawal' => 'required|numeric|min:0',
            'settings.tds_percent' => 'required|numeric|min:0|max:100',
            'settings.admin_charge_percent' => 'required|numeric|min:0|max:100',
            'settings.army_donation_percent' => 'required|numeric|min:0|max:100',
            'settings.referral_percent' => 'required|numeric|min:0|max:100',
            'settings.withdraw_referral_percent' => 'required|numeric|min:0|max:100',
            'settings.marriage_per_id' => 'required|numeric|min:0',
            'settings.self_repurchase_percent' => 'required|numeric|min:0|max:100',
            'settings.max_direct_referrals' => 'required|integer|min:1|max:50',
            'settings.annual_referrals_required' => 'required|integer|min:0|max:100',
            'settings.max_levels' => 'required|integer|min:1|max:20',
            'packages' => 'required|array|min:1',
            'packages.*.label' => 'required|string|max:50',
            'packages.*.amount' => 'required|numeric|min:1',
            'packages.*.referral' => 'required|numeric|min:0',
            'levels' => 'required|array',
        ]);

        $packages = [];
        foreach ($request->input('packages') as $package) {
            $packages[] = [
                'label' => trim($package['label']),
                'amount' => (float) $package['amount'],
                'referral' => (float) $package['referral'],
                'active' => !empty($package['active']),
            ];
        }

        DB::transaction(function () use ($request, $packages) {
            foreach ($request->input('settings') as $key => $value) {
                PlanSetting::where('key', $key)->update(['value' => $value]);
            }

            PlanSetting::where('key', 'packages')->update([
                'value' => json_encode(array_values($packages)),
            ]);

            foreach ($request->input('levels') as $id => $row) {
                LevelIncome::where('id', $id)->update([
                    'members' => $row['members'] ?? 0,
                    'referral_bonus' => $row['referral_bonus'] ?? 0,
                    'perform_bonus' => $row['perform_bonus'] ?? 0,
                    'scholar_bonus' => $row['scholar_bonus'] ?? 0,
                    'magic_bonus' => $row['magic_bonus'] ?? '',
                    'repurchase_income' => $row['repurchase_income'] ?? '0%',
                    'medical_fund_bonus' => $row['medical_fund_bonus'] ?? '---',
                ]);
            }
        });

        return redirect()->route('admin.mlm')->with('success', 'Plan saved. Income, registration, withdrawal and repurchase now follow these values.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}