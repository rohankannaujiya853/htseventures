<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('cr', 10, 2)->default(0.0);
            $table->decimal('dr', 10, 2)->default(0.0);
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->string('work')->nullable();
            $table->text('remark')->nullable();
            $table->boolean('status')->nullable()->default(1); // 1 = active, 0 = inactive
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
