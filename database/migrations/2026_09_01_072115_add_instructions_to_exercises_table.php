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
    Schema::table('exercises', function (Blueprint $table) {
        if (!Schema::hasColumn('exercises', 'instructions')) {
            $table->text('instructions')->nullable();
        }

        if (!Schema::hasColumn('exercises', 'starter_code')) {
            $table->longText('starter_code')->nullable();
        }

        if (!Schema::hasColumn('exercises', 'solution_code')) {
            $table->longText('solution_code')->nullable();
        }

        if (!Schema::hasColumn('exercises', 'exercise_number')) {
            $table->unsignedInteger('exercise_number')->default(1);
        }

        if (!Schema::hasColumn('exercises', 'passing_score')) {
            $table->unsignedTinyInteger('passing_score')->default(70);
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('exercises', function (Blueprint $table) {
        if (Schema::hasColumn('exercises', 'instructions')) {
            $table->dropColumn('instructions');
        }

        if (Schema::hasColumn('exercises', 'starter_code')) {
            $table->dropColumn('starter_code');
        }

        if (Schema::hasColumn('exercises', 'solution_code')) {
            $table->dropColumn('solution_code');
        }

        if (Schema::hasColumn('exercises', 'exercise_number')) {
            $table->dropColumn('exercise_number');
        }

        if (Schema::hasColumn('exercises', 'passing_score')) {
            $table->dropColumn('passing_score');
        }
    });
}
};