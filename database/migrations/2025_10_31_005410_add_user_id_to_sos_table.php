<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('sos', 'user_id')) {
            Schema::table('sos', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->after('id');
            });
        }

        $firstUserId = DB::table('users')->min('id');

        if ($firstUserId) {
            DB::table('sos')->update(['user_id' => $firstUserId]);

            Schema::table('sos', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::table('sos', function (Blueprint $table) {
            if (Schema::hasColumn('sos', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
