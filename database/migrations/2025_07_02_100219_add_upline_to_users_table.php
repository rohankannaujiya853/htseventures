<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('upline')->nullable()->after('Rcount'); // ✅ Add column after Rcount
            $table->string('side')->nullable()->after('upline'); // ✅ Add column after Rcount
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('upline'); // ✅ Rollback ke time column delete ho jayega
        });
    }
};
