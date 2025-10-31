<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('schoolyears', 'user_id')) {
            Schema::table('schoolyears', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->after('id');
            });
        }

        $firstUserId = DB::table('users')->min('id');
        if ($firstUserId) {
            DB::table('schoolyears')->update(['user_id' => $firstUserId]);

            Schema::table('schoolyears', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schoolyears', function (Blueprint $table) {
            if (Schema::hasColumn('schoolyears', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
