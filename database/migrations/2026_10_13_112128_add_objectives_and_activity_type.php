<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "What You'll Learn" list, stored as a JSON array of strings.
        if (!Schema::hasColumn('lessons', 'objectives')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->json('objectives')->nullable()->after('description');
            });
        }

        // reading | quiz | coding  (only added if it does not exist yet)
        if (!Schema::hasColumn('lesson_pages', 'activity_type')) {
            Schema::table('lesson_pages', function (Blueprint $table) {
                $table->string('activity_type', 20)
                    ->default('reading')
                    ->after('content');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('lessons', 'objectives')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->dropColumn('objectives');
            });
        }
    }
};