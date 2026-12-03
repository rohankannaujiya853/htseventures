<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function ($table) {
            $table->dropForeign(['from_user_id']);
        });

        DB::statement('ALTER TABLE wallet_transactions MODIFY from_user_id BIGINT UNSIGNED NULL');

        Schema::table('wallet_transactions', function ($table) {
            $table->foreign('from_user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function ($table) {
            $table->dropForeign(['from_user_id']);
        });

        DB::statement('ALTER TABLE wallet_transactions MODIFY from_user_id BIGINT UNSIGNED NOT NULL');

        Schema::table('wallet_transactions', function ($table) {
            $table->foreign('from_user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
