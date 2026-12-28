<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor_surat', 'tanggal_masuk', 'tanggal_kegiatan',
        'pengirim', 'isi_surat', 'file_path', 'file_name',
        'file_size', 'created_by',
    ];
}