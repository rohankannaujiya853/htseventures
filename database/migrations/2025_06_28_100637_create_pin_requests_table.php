<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePinRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('pin_requests', function (Blueprint $table) {
            $table->id();
            $table->string('member_id');
            $table->string('name')->nullable();
            $table->integer('quantity');
            $table->text('message')->nullable();
            $table->string('status')->default('pending');
              $table->string('transaction_id')->nullable();
            $table->string('screenshot')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pin_requests');
    }
}
