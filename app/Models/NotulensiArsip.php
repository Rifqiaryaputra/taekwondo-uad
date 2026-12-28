<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotulensiArsip extends Model
{
    protected $table = 'notulensi_arsip';

    protected $fillable = [
        'judul', 'jenis_dokumen', 'tanggal', 'ringkasan',
        'file_path', 'file_name', 'file_size', 'created_by',
    ];
}
