<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\IncomeService;
use App\Services\MarriageFundService;
use Illuminate\Console\Command;

class SyncPlanBonusesCommand extends Command
{
    protected $signature = 'htse:sync-plan {--marriage-backfill : Record ₹45 marriage contributions for active members missing this year}';

    protected $description = 'Re-check level bonuses and optional marriage fund backfill for active members';

    public function handle(IncomeService $incomeService, MarriageFundService $marriageFund): int
    {
        $active = User::where('status', 'active')->where('role', 'member')->get();
        $bar = $this->output->createProgressBar($active->count());

        foreach ($active as $member) {
            $incomeService->processLevelBonuses($member);

            if ($this->option('marriage-backfill')) {
                $exists = $member->id && \App\Models\MarriageFundContribution::where('user_id', $member->id)
                    ->whereHas('pool', fn ($q) => $q->where('year', (int) now()->year))
                    ->exists();
                if (!$exists) {
                    $marriageFund->recordContribution($member);
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Done.');

        return self::SUCCESS;
    }
}