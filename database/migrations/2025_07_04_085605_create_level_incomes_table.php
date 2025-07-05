<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('level_incomes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // logged in user id
        $table->integer('level');              // 1 to 12
        $table->integer('members')->default(0);
        $table->decimal('amount', 12, 2)->default(0);
        $table->decimal('received', 15, 2)->default(0);
        $table->string('upgrade')->nullable();
        $table->decimal('sponsor', 12, 2)->default(0);
        $table->decimal('profit', 15, 2)->default(0);
        $table->string('rank')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('level_incomes');
    }
};
