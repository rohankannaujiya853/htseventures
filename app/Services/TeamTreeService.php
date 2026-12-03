<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class TeamTreeService
{
    public const MAX_DIRECT_REFERRALS = 5;

    public function findPlacementSponsor(string $originalSponsorId): ?string
    {
        $sponsor = User::where('memberId', $originalSponsorId)->first();

        if (!$sponsor) {
            return null;
        }

        $directCount = User::where('SponsorId', $sponsor->memberId)->count();

        if ($directCount < $this->maxDirect()) {
            return $sponsor->memberId;
        }

        $firstDownline = User::where('SponsorId', $sponsor->memberId)
            ->orderBy('id', 'ASC')
            ->first();

        if ($firstDownline) {
            return $this->findPlacementSponsor($firstDownline->memberId);
        }

        return $sponsor->memberId;
    }

    public function membersAtLevel(string $sponsorId, int $targetLevel, int $currentLevel = 1): Collection
    {
        if ($currentLevel > $targetLevel) {
            return collect();
        }

        if ($currentLevel === 1) {
            $directMembers = User::where('SponsorId', $sponsorId)
                ->orderBy('id')
                ->limit($this->maxDirect())
                ->get();
        } else {
            $directMembers = User::where('SponsorId', $sponsorId)->orderBy('id')->get();
        }

        if ($currentLevel === $targetLevel) {
            return $directMembers;
        }

        $nextLevelMembers = collect();
        foreach ($directMembers as $member) {
            $nextLevelMembers = $nextLevelMembers->merge(
                $this->membersAtLevel($member->memberId, $targetLevel, $currentLevel + 1)
            );
        }

        return $nextLevelMembers;
    }

    public function countActiveMembersAtLevel(string $memberId, int $targetLevel): int
    {
        return $this->membersAtLevel($memberId, $targetLevel)
            ->where('status', 'active')
            ->count();
    }

    public function countDirectActiveReferralsInYear(string $memberId, int $year): int
    {
        return User::where('SponsorId', $memberId)
            ->where('status', 'active')
            ->whereYear('created_at', $year)
            ->count();
    }

    public function incrementBinaryLegCount(User $newMember): void
    {
        if (!$newMember->upline || !$newMember->side) {
            return;
        }

        $upline = User::where('memberId', $newMember->upline)->first();
        if (!$upline) {
            return;
        }

        if (strtoupper($newMember->side) === 'L') {
            $upline->increment('Lcount');
        } elseif (strtoupper($newMember->side) === 'R') {
            $upline->increment('Rcount');
        }
    }

    public function maxDirect(): int
    {
        return max(1, (int) PlanConfig::number('max_direct_referrals', self::MAX_DIRECT_REFERRALS));
    }
}