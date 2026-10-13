<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_page_completions', function (Blueprint $table) {
            $table->enum('completion_type', [
                'viewed',
                'quiz',
                'coding',
            ])->default('viewed')->after('lesson_page_id');
        });
    }

    public function down(): void
    {
        Schema::table('lesson_page_completions', function (Blueprint $table) {
            $table->dropColumn('completion_type');
        });
    }
};