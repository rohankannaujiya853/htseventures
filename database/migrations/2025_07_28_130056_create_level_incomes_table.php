<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLevelIncomesTable extends Migration
{
    public function up()
    {
        Schema::create('level_incomes', function (Blueprint $table) {
            $table->id();
            $table->integer('level')->unique();
            $table->bigInteger('members');
            $table->bigInteger('referral_bonus')->nullable();
            $table->bigInteger('perform_bonus')->nullable();
            $table->bigInteger('scholar_bonus')->nullable();
            $table->string('magic_bonus')->nullable();
            $table->bigInteger('sister_spot_bonus')->nullable();
            $table->string('repurchase_income')->nullable(); // Store percentage as string like '2%'
            $table->string('medical_fund_bonus')->nullable(); // Store as string: ₹1,00,000 etc.
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('level_incomes');
    }
}
