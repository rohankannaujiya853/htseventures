<?php

namespace App\Services;

use App\Models\MarriageApplication;
use App\Models\MarriageFundContribution;
use App\Models\MarriageFundPool;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MarriageFundService
{
    public const CONTRIBUTION_PER_ID = 45.0;

    public function recordContribution(User $member): void
    {
        $year = (int) now()->year;

        DB::transaction(function () use ($member, $year) {
            $pool = MarriageFundPool::firstOrCreate(
                ['year' => $year],
                ['total_amount' => 0, 'contribution_count' => 0]
            );

            $pool->increment('contribution_count');
            $amount = PlanConfig::number('marriage_per_id', self::CONTRIBUTION_PER_ID);
            $pool->increment('total_amount', $amount);

            MarriageFundContribution::create([
                'marriage_fund_pool_id' => $pool->id,
                'user_id' => $member->id,
                'member_id' => $member->memberId,
                'amount' => $amount,
            ]);
        });
    }

    public function distributePoolForYear(int $distributionYear, int $poolYear): array
    {
        $pool = MarriageFundPool::where('year', $poolYear)->first();
        if (!$pool || (float) $pool->total_amount <= 0) {
            return ['error' => 'No marriage fund pool for year ' . $poolYear];
        }

        $applications = MarriageApplication::where('distribution_year', $distributionYear)
            ->where('pool_year', $poolYear)
            ->where('status', 'approved')
            ->whereNull('paid_at')
            ->get();

        if ($applications->isEmpty()) {
            return ['error' => 'No approved marriage applications for distribution year ' . $distributionYear];
        }

        $perPerson = round((float) $pool->total_amount / $applications->count(), 2);

        $incomeService = app(IncomeService::class);

        DB::transaction(function () use ($applications, $perPerson, $pool, $distributionYear, $poolYear, $incomeService) {
            foreach ($applications as $application) {
                $user = User::find($application->user_id);
                if ($user) {
                    $incomeService->credit(
                        $user,
                        $perPerson,
                        'marriage_fund',
                        'Marriage fund distribution (pool ' . $poolYear . ', year ' . $distributionYear . ')'
                    );
                }

                $application->update([
                    'payout_amount' => $perPerson,
                    'paid_at' => now(),
                    'status' => 'paid',
                ]);
            }

            $pool->update([
                'distributed_at' => now(),
                'distribution_year' => $distributionYear,
                'payout_per_marriage' => $perPerson,
            ]);
        });

        return [
            'success' => true,
            'pool_year' => $poolYear,
            'distribution_year' => $distributionYear,
            'total' => (float) $pool->total_amount,
            'marriages' => $applications->count(),
            'per_person' => $perPerson,
        ];
    }
}