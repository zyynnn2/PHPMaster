<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();

            // Exercise belongs to a lesson
            $table->unsignedBigInteger('lesson_id');

            $table->string('title');

            $table->text('description')->nullable();

            $table->enum('difficulty', [
                'easy',
                'medium',
                'hard'
            ])->default('easy');

            // Instructions shown to the student
            $table->longText('instructions')->nullable();

            // Code already provided to the student
            $table->longText('starter_code')->nullable();

            // Correct solution
            $table->longText('solution_code')->nullable();

            // Order of exercise inside the lesson
            $table->integer('exercise_number')->default(1);

            // Score required to pass
            $table->integer('passing_score')->default(70);

            $table->timestamps();

            // Lesson relationship
            $table->foreign('lesson_id')
                ->references('id')
                ->on('lessons')
                ->onDelete('cascade');

            // Prevent duplicate exercise numbers
            // inside the same lesson
            $table->unique([
                'lesson_id',
                'exercise_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};