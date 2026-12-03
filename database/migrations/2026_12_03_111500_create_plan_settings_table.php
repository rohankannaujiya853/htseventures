<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label');
            $table->string('group_name')->default('general');
            $table->timestamps();
        });

        $now = now();
        $packages = json_encode([
            ['label' => 'BASIC', 'amount' => 749, 'referral' => 150, 'active' => true],
            ['label' => 'STANDARD', 'amount' => 1499, 'referral' => 300, 'active' => true],
            ['label' => 'LUXURY', 'amount' => 3499, 'referral' => 1000, 'active' => true],
            ['label' => 'BASIC OLD', 'amount' => 649, 'referral' => 150, 'active' => false],
            ['label' => 'LUXURY OLD', 'amount' => 2999, 'referral' => 1000, 'active' => false],
        ]);

        $rows = [
            ['min_withdrawal', '1', 'Minimum withdrawal (₹)', 'money'],
            ['tds_percent', '5', 'TDS %', 'charges'],
            ['admin_charge_percent', '5', 'Admin charge %', 'charges'],
            ['army_donation_percent', '2', 'Indian Army donation %', 'charges'],
            ['referral_percent', '2', 'Extra referral % of package', 'income'],
            ['withdraw_referral_percent', '2', 'Sponsor % on withdrawal', 'income'],
            ['marriage_per_id', '45', 'Sister Spot / Marriage fund per new ID (₹)', 'income'],
            ['self_repurchase_percent', '8', 'Self repurchase %', 'income'],
            ['max_direct_referrals', '5', 'Maximum direct members before overflow', 'structure'],
            ['annual_referrals_required', '5', 'Referrals required each year for medical and sister spot', 'structure'],
            ['max_levels', '13', 'How many upline levels get level and repurchase income', 'structure'],
            ['packages', $packages, 'Joining packages', 'packages'],
        ];

        DB::table('plan_settings')->insert(array_map(fn ($row) => [
            'key' => $row[0],
            'value' => $row[1],
            'label' => $row[2],
            'group_name' => $row[3],
            'created_at' => $now,
            'updated_at' => $now,
        ], $rows));
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_settings');
    }
};