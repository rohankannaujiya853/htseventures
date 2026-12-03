<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

             $table->string('SponsorId')->nullable();
            $table->string('SponsorIdname')->nullable();
               $table->string('memberId')->unique(); // Unique member ID
            $table->string('name');
            // $table->string('email')->nullable(); // ✅ Email NOT unique now
            $table->string('email')->unique(); // ✅ Email unique now
            $table->integer('quantity')->default(30);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('backup_password')->nullable();
            $table->string('role')->default('member');
            $table->string('package')->required();



            $table->string('country')->nullable();
            $table->string('phone')->nullable();
            $table->string('upi')->nullable();
            $table->string('epin')->nullable();


            $table->decimal('amount', 8, 2)->default(0);

            $table->integer('Lcount')->default(0);
            $table->integer('Rcount')->default(0);
            $table->string('upline')->nullable();
            $table->string('side')->nullable();

            $table->string('status')->default('inactive'); // ✅ Status now has a default value inactive

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
