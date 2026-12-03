<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     // database/migrations/xxxx_xx_xx_create_wallet_transactions_table.php
Schema::create('wallet_transactions', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('from_user_id');
    $table->unsignedBigInteger('to_user_id');
    $table->decimal('amount', 10, 2); // Requested amount
    $table->decimal('tds', 10, 2)->default(0);
    $table->decimal('admin_charge', 10, 2)->default(0);
    $table->decimal('net_amount', 10, 2)->default(0); // Final Payable
    $table->string('description')->nullable();
    $table->string('status')->default('pending');
    $table->timestamps();

    $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
