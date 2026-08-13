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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('total_study_time')->default(0)->after('status');
            $table->timestamp('last_activity_at')->nullable()->after('total_study_time');
        });

        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->unsignedBigInteger('study_time_seconds')->default(0)->after('last_viewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['total_study_time', 'last_activity_at']);
        });

        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->dropColumn('study_time_seconds');
        });
    }
};
