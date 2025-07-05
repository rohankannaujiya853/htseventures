<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pin_requests', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->after('quantity');
            $table->string('screenshot')->nullable()->after('transaction_id');
            $table->decimal('amount', 10, 2)->nullable()->after('screenshot');
        });
    }

    public function down(): void
    {
        Schema::table('pin_requests', function (Blueprint $table) {
            $table->dropColumn(['transaction_id', 'screenshot', 'amount']);
        });
    }
};
