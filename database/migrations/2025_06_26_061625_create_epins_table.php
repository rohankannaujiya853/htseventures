<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEpinsTable extends Migration
{
    public function up()
    {
            Schema::create('epins', function (Blueprint $table) {
                $table->id();
                $table->string('epin_number', 20)->unique();
                $table->integer('price');
                $table->string('status', 10)->default('un-used'); // Changed to string with default
                $table->string('user_id');
                // $table->string('total_pin');
                $table->string('memberId');
                $table->string('used_member_details')->nullable();
                $table->string('login_member_details')->nullable();
                $table->timestamp('date_of_use')->nullable();
                $table->string('TransferID')->nullable();// when migrate the create field
                $table->timestamps();
            });
    }

    public function down()
    {
        Schema::dropIfExists('epins');
    }
}
