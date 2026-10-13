<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_page_completions', function (Blueprint $table) {
            $table->unsignedInteger('points_earned')
                ->default(0)
                ->after('quiz_score');
        });
    }

    public function down(): void
    {
        Schema::table('lesson_page_completions', function (Blueprint $table) {
            $table->dropColumn('points_earned');
        });
    }
};