<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = [
        'kode_surat', 'divisi', 'nomor_surat', 'jenis_surat',
        'tanggal_surat', 'keterangan', 'file_path', 'file_name',
        'file_size', 'created_by',
    ];
}