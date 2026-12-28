<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin', 'petugas', 'sekretaris', 'anggota') NOT NULL DEFAULT 'anggota'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->where('role', 'sekretaris')->update(['role' => 'petugas']);
            DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin', 'petugas', 'anggota') NOT NULL DEFAULT 'anggota'");
        }
    }
};
