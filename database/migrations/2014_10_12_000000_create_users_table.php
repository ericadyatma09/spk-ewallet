<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // This project may be deployed with an existing users table imported from MySQL.
        // Preserve that table and its accounts; only create it for an empty database.
        if (Schema::hasTable('users')) {
            return;
        }

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'masyarakat'])->default('masyarakat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // This table stores user accounts and may predate the migration.
        // Keep it intact during automatic rollback to avoid deleting accounts.
    }
};
