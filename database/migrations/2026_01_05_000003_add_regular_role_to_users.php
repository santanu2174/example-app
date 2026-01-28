<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','user','instructor','regular') NOT NULL DEFAULT 'user'");
        DB::table('users')->where('email', 'regular@example.com')->update(['role' => 'regular']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->where('role', 'regular')->update(['role' => 'user']);
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','user','instructor') NOT NULL DEFAULT 'user'");
    }
};
