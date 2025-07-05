<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('kycs', function (Blueprint $table) {
        $table->string('pan_number')->nullable()->after('aadhaar_number');
    });
}

public function down()
{
    Schema::table('kycs', function (Blueprint $table) {
        $table->dropColumn('pan_number');
    });
}

};
