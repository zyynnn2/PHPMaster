<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_topics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lesson_module_id')
                ->constrained('lesson_modules')
                ->cascadeOnDelete();

            $table->unsignedInteger('topic_number');
            $table->string('title');
            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique([
                'lesson_module_id',
                'topic_number',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_topics');
    }
};