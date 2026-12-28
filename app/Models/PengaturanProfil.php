<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanProfil extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_profil';

    protected $fillable = [
        'logo_unit_kegiatan',
        'logo_universitas',
        'nama_unit_kegiatan',
        'nama_universitas',
        'alamat_sekretariat',
    ];

    public function logoUnitUrl(): ?string
    {
        return self::resolveStorageUrl($this->logo_unit_kegiatan);
    }

    public static function resolveStorageUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }

    public static function instance(): self
    {
        // Selalu pakai baris pertama (singleton). Hanya buat id=1 bila tabel masih kosong.
        $row = self::query()->first();

        if (! $row) {
            $row = new self;
            $row->id = 1;
            $row->save();
        }

        return $row;
    }
}
