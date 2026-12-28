<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notulensi_arsip', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('jenis_dokumen', [
                'Notulensi Rapat',
                'Proposal',
                'LPJ',
                'SK & Dokumen Lain',
            ]);
            $table->date('tanggal');
            $table->longText('ringkasan')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notulensi_arsip');
    }
};
