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
        /*
         * Fix users.full_name
         */
        if (Schema::hasTable('users')) {

            if (
                Schema::hasColumn('users', 'name') &&
                !Schema::hasColumn('users', 'full_name')
            ) {
                Schema::table('users', function (Blueprint $table) {
                    $table->renameColumn('name', 'full_name');
                });
            }

            if (
                !Schema::hasColumn('users', 'name') &&
                !Schema::hasColumn('users', 'full_name')
            ) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('full_name');
                });
            }
        }

        /*
         * Fix missing sessions table
         */
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty.
        // This repair migration is designed to safely correct
        // an existing production database.
    }
};