<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lesson_id')
                ->constrained('lessons')
                ->cascadeOnDelete();

            // Used for quick quizzes tied to a specific lesson page/topic.
            // NULL means this is a summative assessment question.
            $table->foreignId('lesson_page_id')
                ->nullable()
                ->constrained('lesson_pages')
                ->cascadeOnDelete();

            $table->enum('type', [
                'quick_quiz',
                'summative'
            ]);

            $table->unsignedInteger('question_number');

            $table->text('question');

            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d');

            // Store a, b, c, or d.
            $table->enum('correct_answer', [
                'a',
                'b',
                'c',
                'd'
            ]);

            $table->timestamps();

            $table->unique([
                'lesson_id',
                'type',
                'question_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_questions');
    }
};