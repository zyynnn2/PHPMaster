<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_page_completions', function (Blueprint $table) {
            $table->id();

            // users.id = INT (signed)
            $table->integer('user_id');

            // lessons.id = BIGINT UNSIGNED
            $table->unsignedBigInteger('lesson_id');

            // lesson_pages.id = BIGINT UNSIGNED
            $table->unsignedBigInteger('lesson_page_id');

            $table->unsignedInteger('quiz_score')->default(0);

            $table->boolean('passed')->default(false);

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('lesson_id')
                ->references('id')
                ->on('lessons')
                ->cascadeOnDelete();

            $table->foreign('lesson_page_id')
                ->references('id')
                ->on('lesson_pages')
                ->cascadeOnDelete();

            $table->unique([
                'user_id',
                'lesson_page_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_page_completions');
    }
};