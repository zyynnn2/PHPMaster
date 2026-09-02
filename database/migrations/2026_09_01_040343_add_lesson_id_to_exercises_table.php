<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // lesson_id is already created in create_exercises_table.
    }

    public function down(): void
    {
        // Nothing to reverse.
    }
};