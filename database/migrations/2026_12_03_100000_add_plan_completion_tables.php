<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'IntroducerId')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('IntroducerId')->nullable()->after('SponsorIdname');
            });
        }

        Schema::create('marriage_fund_pools', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->unsignedInteger('contribution_count')->default(0);
            $table->unsignedSmallInteger('distribution_year')->nullable();
            $table->decimal('payout_per_marriage', 14, 2)->nullable();
            $table->timestamp('distributed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('marriage_fund_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marriage_fund_pool_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('member_id');
            $table->decimal('amount', 10, 2);
            $table->timestamps();
        });

        Schema::create('marriage_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('member_id');
            $table->unsignedSmallInteger('pool_year');
            $table->unsignedSmallInteger('distribution_year');
            $table->string('applicant_name');
            $table->string('spouse_name')->nullable();
            $table->text('notes')->nullable();
            $table->string('document')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('payout_amount', 14, 2)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('claim_year');
            $table->unsignedTinyInteger('qualified_level');
            $table->decimal('amount_requested', 14, 2);
            $table->decimal('amount_approved', 14, 2)->nullable();
            $table->string('status')->default('pending');
            $table->text('description')->nullable();
            $table->string('document')->nullable();
            $table->text('admin_remark')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'claim_year']);
        });

        Schema::create('sister_spot_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('claim_year');
            $table->decimal('amount_requested', 14, 2);
            $table->decimal('amount_approved', 14, 2)->nullable();
            $table->string('status')->default('pending');
            $table->text('description')->nullable();
            $table->string('document')->nullable();
            $table->text('admin_remark')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'claim_year']);
        });

        Schema::create('gift_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('level');
            $table->string('gift_name');
            $table->string('status')->default('pending');
            $table->text('shipping_address')->nullable();
            $table->text('admin_remark')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'level']);
        });

        if (Schema::hasTable('level_incomes')) {
            DB::table('level_incomes')->update(['sister_spot_bonus' => 0]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gift_claims');
        Schema::dropIfExists('sister_spot_claims');
        Schema::dropIfExists('medical_claims');
        Schema::dropIfExists('marriage_applications');
        Schema::dropIfExists('marriage_fund_contributions');
        Schema::dropIfExists('marriage_fund_pools');

        if (Schema::hasColumn('users', 'IntroducerId')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('IntroducerId');
            });
        }
    }
};