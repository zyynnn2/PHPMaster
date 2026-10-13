<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('lesson_pages', 'activity_number')) {
            Schema::table('lesson_pages', function (Blueprint $table) {
                $table->unsignedInteger('activity_number')
                    ->default(1)
                    ->after('lesson_topic_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('lesson_pages', 'activity_number')) {
            Schema::table('lesson_pages', function (Blueprint $table) {
                $table->dropColumn('activity_number');
            });
        }
    }
};