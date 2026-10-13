<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_pages', function (Blueprint $table) {
            $table->enum('activity_type', [
                'reading',
                'quiz',
                'coding',
            ])->default('reading')->after('content');

            $table->unsignedInteger('points')
                ->default(5)
                ->after('activity_type');
        });
    }

    public function down(): void
    {
        Schema::table('lesson_pages', function (Blueprint $table) {
            $table->dropColumn([
                'activity_type',
                'points',
            ]);
        });
    }
};