<?php

namespace App\Models;

use App\Services\AnggotaService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NON_AKTIF = 'non-aktif';

    public const STATUS_ALUMNI = 'alumni';

    protected $fillable = [
        'id_anggota',
        'nama_lengkap',
        'nim',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_whatsapp',
        'foto_dobok',
        'foto_base64',
        'fakultas_id',
        'program_studi_id',
        'no_bpjs',
        'bpjstk_nomor',
        'bpjstk_path',
        'ktm_path',
        'status_anggota',
        'qr_code',
        'qr_svg',
    ];

    protected static function booted(): void
    {
        // Semua jalur pembuatan anggota (form admin, import, registrasi, dsb.)
        // otomatis menyimpan QR SVG permanen di database.
        static::creating(function (Anggota $anggota) {
            if (blank($anggota->qr_svg) && filled($anggota->id_anggota)) {
                $anggota->qr_svg = app(AnggotaService::class)
                    ->generateQrSvg($anggota->id_anggota);
            }
        });
    }

    public static function statusList(): array
    {
        return [
            self::STATUS_AKTIF,
            self::STATUS_NON_AKTIF,
            self::STATUS_ALUMNI,
        ];
    }

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Pastikan kolom qr_svg terisi (lazy-generate sekali saja).
     */
    public function ensureQrSvg(): string
    {
        return app(AnggotaService::class)->ensureQrSvg($this);
    }

    /**
     * QR Code sebagai Data URI, langsung dari kolom qr_svg di database.
     */
    public function qrSvgDataUri(): string
    {
        return app(AnggotaService::class)->qrDataUri($this);
    }

    public function qrDownloadFilename(): string
    {
        return app(AnggotaService::class)->qrFilename($this);
    }

    /**
     * Foto anggota siap pakai untuk <img src="...">.
     * Prioritas: data URI base64 di database, lalu file lama di disk public, lalu null.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (filled($this->foto_base64)) {
            return $this->foto_base64;
        }

        $path = trim((string) $this->foto_dobok);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        $storageRelative = ltrim(preg_replace('#^/?storage/#', '', $path), '/');
        if (file_exists(storage_path('app/public/'.$storageRelative))) {
            return asset('storage/'.$storageRelative);
        }

        return null;
    }

    public function getBpjstkUrlAttribute(): ?string
    {
        return $this->dokumenUrl($this->bpjstk_path);
    }

    public function getKtmUrlAttribute(): ?string
    {
        return $this->dokumenUrl($this->ktm_path);
    }

    private function dokumenUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public function user(): HasOne
    {
        // Selalu kembalikan akun ANGGOTA (bukan akun petugas terpisah yang mungkin dibuat).
        return $this->hasOne(User::class)->where('role', User::ROLE_ANGGOTA);
    }

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function izinSakit(): HasMany
    {
        return $this->hasMany(IzinSakit::class);
    }
}
