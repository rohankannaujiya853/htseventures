<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'type')) {
                $table->string('type')->default('referral')->after('amount');
            }
            if (!Schema::hasColumn('payments', 'status')) {
                $table->string('status')->default('pending')->after('type');
            }
            if (!Schema::hasColumn('payments', 'account_holder_name')) {
                $table->string('account_holder_name')->nullable();
            }
            if (!Schema::hasColumn('payments', 'account_number')) {
                $table->string('account_number')->nullable();
            }
            if (!Schema::hasColumn('payments', 'ifsc_code')) {
                $table->string('ifsc_code')->nullable();
            }
            if (!Schema::hasColumn('payments', 'bank_name')) {
                $table->string('bank_name')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            foreach (['type', 'status', 'account_holder_name', 'account_number', 'ifsc_code', 'bank_name'] as $column) {
                if (Schema::hasColumn('payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
