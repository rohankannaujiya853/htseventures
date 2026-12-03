<?php

namespace App\Services;

use App\Models\LevelIncome;
use App\Models\User;

class ReferralEligibilityService
{
    public function __construct(private TeamTreeService $teamTree)
    {
    }

    public function hasMinimumAnnualReferrals(User $user, ?int $year = null): bool
    {
        $year = $year ?? (int) now()->year;
        $count = $this->teamTree->countDirectActiveReferralsInYear($user->memberId, $year);

        return $count >= (int) PlanConfig::number('annual_referrals_required', 5);
    }

    public function highestQualifiedLevel(User $user): int
    {
        $levels = LevelIncome::orderByDesc('level')->get();

        foreach ($levels as $level) {
            $active = $this->teamTree->countActiveMembersAtLevel($user->memberId, (int) $level->level);
            if ($active >= (int) $level->members) {
                return (int) $level->level;
            }
        }

        return 0;
    }

    public function medicalCapForUser(User $user): ?float
    {
        $level = $this->highestQualifiedLevel($user);

        $config = LevelIncome::where('level', $level)->first();
        if (!$config || !$config->medical_fund_bonus || $config->medical_fund_bonus === '---') {
            return null;
        }

        $numeric = (float) preg_replace('/[^\d.]/', '', (string) $config->medical_fund_bonus);

        return $numeric > 0 ? $numeric : null;
    }
}