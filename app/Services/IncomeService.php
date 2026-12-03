<?php

namespace App\Services;

use App\Models\GiftClaim;
use App\Models\Income;
use App\Models\LevelIncome;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class IncomeService
{
    public function __construct(
        private TeamTreeService $teamTree,
        private MarriageFundService $marriageFund,
    ) {
    }

    public function credit(User $user, float $amount, string $work, string $remark): void
    {
        if ($amount <= 0) {
            return;
        }

        DB::transaction(function () use ($user, $amount, $work, $remark) {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0]
            );

            $wallet->increment('balance', $amount);
            $balance = (float) $wallet->fresh()->balance;

            Income::create([
                'user_id' => $user->id,
                'cr' => $amount,
                'dr' => 0,
                'total_amount' => $balance,
                'work' => $work,
                'remark' => $remark,
                'status' => 1,
            ]);
        });
    }

    public function debit(User $user, float $amount, string $work, string $remark): bool
    {
        if ($amount <= 0) {
            return false;
        }

        return DB::transaction(function () use ($user, $amount, $work, $remark) {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0]
            );

            if ((float) $wallet->balance < $amount) {
                return false;
            }

            $wallet->decrement('balance', $amount);
            $balance = (float) $wallet->fresh()->balance;

            Income::create([
                'user_id' => $user->id,
                'cr' => 0,
                'dr' => $amount,
                'total_amount' => $balance,
                'work' => $work,
                'remark' => $remark,
                'status' => 1,
            ]);

            return true;
        });
    }

    public function balance(User $user): float
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        return (float) $wallet->balance;
    }

    public function processActivation(User $member): void
    {
        $package = (int) $member->package;
        $rewardAmount = PlanConfig::referralAmountForPackage($package);

        $this->marriageFund->recordContribution($member);

        $sponsor = $this->findSponsor($member);
        $referralPayee = $sponsor;
        if ($member->IntroducerId) {
            $introducer = User::where('memberId', $member->IntroducerId)->first();
            if ($introducer) {
                $referralPayee = $introducer;
            }
        }

        if (!$sponsor) {
            $this->processLevelBonuses($member);
            return;
        }

        if ($rewardAmount > 0 && $referralPayee) {
            $alreadyRewarded = Income::where('user_id', $referralPayee->id)
                ->where('work', 'referral_income')
                ->where('remark', 'LIKE', '%(' . $member->memberId . ')%')
                ->exists();

            if (!$alreadyRewarded) {
                $this->credit(
                    $referralPayee,
                    $rewardAmount,
                    'referral_income',
                    'Referral income from ' . $member->name . ' (' . $member->memberId . ')'
                );
            }
        }

        if ($package > 0 && $referralPayee) {
            $already2Percent = Income::where('user_id', $referralPayee->id)
                ->where('work', 'referral_bonus_2percent')
                ->where('remark', 'LIKE', '%(' . $member->memberId . ')%')
                ->exists();

            if (!$already2Percent) {
                $this->credit(
                    $referralPayee,
                    round($package * PlanConfig::percent('referral_percent', 2), 2),
                    'referral_bonus_2percent',
                    'Referral bonus 2 percent from ' . $member->name . ' (' . $member->memberId . ')'
                );
            }
        }

        $this->processLevelBonuses($member);
    }

    public function processLevelBonuses(User $startingMember): void
    {
        $current = $this->findSponsor($startingMember);
        $depth = 1;

        $maxLevels = max(1, (int) PlanConfig::number('max_levels', 13));

        while ($current && $depth <= $maxLevels) {
            $this->payQualifiedLevelBonuses($current);
            $current = $this->findSponsor($current);
            $depth++;
        }
    }

    private function payQualifiedLevelBonuses(User $user): void
    {
        $levels = LevelIncome::orderBy('level')->get();

        foreach ($levels as $level) {
            $activeCount = $this->teamTree->countActiveMembersAtLevel($user->memberId, (int) $level->level);
            if ($activeCount < (int) $level->members) {
                continue;
            }

            $cashBonuses = [
                'perform_bonus' => (float) ($level->perform_bonus ?? 0),
                'scholar_bonus' => (float) ($level->scholar_bonus ?? 0),
            ];

            foreach ($cashBonuses as $type => $amount) {
                if ($amount <= 0) {
                    continue;
                }

                $alreadyPaid = Income::where('user_id', $user->id)
                    ->where('work', $type)
                    ->where('remark', 'LIKE', '%Level ' . $level->level . '%')
                    ->exists();

                if ($alreadyPaid) {
                    continue;
                }

                $this->credit(
                    $user,
                    $amount,
                    $type,
                    ucfirst(str_replace('_', ' ', $type)) . ' for Level ' . $level->level
                );
            }

            $giftName = trim((string) ($level->magic_bonus ?? ''));
            if ($giftName !== '' && !in_array($giftName, ['-----', '------'], true)) {
                GiftClaim::firstOrCreate(
                    ['user_id' => $user->id, 'level' => (int) $level->level],
                    ['gift_name' => $giftName, 'status' => 'pending']
                );
            }
        }
    }

    public function findSponsor(User $user): ?User
    {
        $sponsorId = $user->SponsorId ?: ($user->getAttribute('sponsorId') ?? null);
        if (!$sponsorId) {
            return null;
        }

        return User::where('memberId', $sponsorId)->first();
    }
}