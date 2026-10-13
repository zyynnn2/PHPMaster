<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_pages', function (Blueprint $table) {
            $table->foreignId('lesson_module_id')
                ->nullable()
                ->after('lesson_id')
                ->constrained('lesson_modules')
                ->cascadeOnDelete();

            $table->foreignId('lesson_topic_id')
                ->nullable()
                ->after('lesson_module_id')
                ->constrained('lesson_topics')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('lesson_pages', function (Blueprint $table) {
            $table->dropForeign([
                'lesson_module_id',
            ]);

            $table->dropForeign([
                'lesson_topic_id',
            ]);

            $table->dropColumn([
                'lesson_module_id',
                'lesson_topic_id',
            ]);
        });
    }
};