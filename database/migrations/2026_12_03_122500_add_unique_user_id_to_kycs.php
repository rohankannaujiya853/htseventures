<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateUsers = DB::table('kycs')
            ->select('user_id')
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->havingRaw('count(*) > 1')
            ->pluck('user_id');

        foreach ($duplicateUsers as $userId) {
            $keepId = DB::table('kycs')->where('user_id', $userId)->orderByDesc('id')->value('id');
            DB::table('kycs')->where('user_id', $userId)->where('id', '!=', $keepId)->delete();
        }

        Schema::table('kycs', function (Blueprint $table) {
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('kycs', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
};
