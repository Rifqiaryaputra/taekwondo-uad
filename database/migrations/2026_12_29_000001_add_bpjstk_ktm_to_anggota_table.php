<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('bpjstk_nomor', 50)->nullable()->after('no_bpjs');
            $table->string('bpjstk_path')->nullable()->after('bpjstk_nomor');
            $table->string('ktm_path')->nullable()->after('bpjstk_path');
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->dropColumn(['bpjstk_nomor', 'bpjstk_path', 'ktm_path']);
        });
    }
};
