<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {

            $table->id();

            // Match existing users.id = INT(11)
            $table->integer('user_id');

            $table->unsignedInteger('lessons_completed')
                ->default(0);

            $table->unsignedInteger('exercises_solved')
                ->default(0);

            $table->unsignedInteger('practice_minutes')
                ->default(0);

            $table->decimal('overall_progress', 5, 2)
                ->default(0);

            $table->timestamps();

            $table->unique('user_id');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};