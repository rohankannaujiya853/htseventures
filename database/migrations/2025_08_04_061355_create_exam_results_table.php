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
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('total_questions');
            $table->integer('attempted');
            $table->integer('correct');
            $table->integer('wrong');
            $table->integer('marks_obtained');
            $table->json('answers')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('continue')->default(0);
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('exam')->onDelete('cascade');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Uncomment if you have users table

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};
