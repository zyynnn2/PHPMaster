<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lesson_id')
                ->constrained('lessons')
                ->cascadeOnDelete();

            $table->unsignedInteger('module_number');
            $table->string('title');
            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique([
                'lesson_id',
                'module_number',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_modules');
    }
};