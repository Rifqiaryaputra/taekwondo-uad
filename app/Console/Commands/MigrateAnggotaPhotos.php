<?php

namespace App\Console\Commands;

use App\Models\Anggota;
use App\Services\AnggotaService;
use Illuminate\Console\Command;

class MigrateAnggotaPhotos extends Command
{
    protected $signature = 'anggota:migrate-photos
                            {--force : Timpa foto_base64 yang sudah terisi}';

    protected $description = 'Konversi file foto anggota lama ke kolom foto_base64 di database';

    public function handle(AnggotaService $service): int
    {
        $force = (bool) $this->option('force');

        $query = Anggota::query()->whereNotNull('foto_dobok')->where('foto_dobok', '!=', '');

        if (! $force) {
            $query->where(function ($query) {
                $query->whereNull('foto_base64')->orWhere('foto_base64', '');
            });
        }

        $converted = 0;
        $missing = 0;
        $failed = 0;

        $query->chunkById(50, function ($members) use ($service, &$converted, &$missing, &$failed) {
            foreach ($members as $anggota) {
                $fullPath = $service->resolveFotoPath($anggota->foto_dobok);

                if ($fullPath === null) {
                    $missing++;

                    continue;
                }

                try {
                    $dataUri = $service->compressImageToDataUri($fullPath);
                    $anggota->forceFill(['foto_base64' => $dataUri])->saveQuietly();
                    $converted++;
                } catch (\Throwable $e) {
                    $failed++;
                    $this->warn("Gagal memproses {$anggota->id_anggota}: {$e->getMessage()}");
                }
            }
        });

        $this->info("Selesai: {$converted} foto dikonversi, {$missing} file tidak ditemukan, {$failed} gagal.");

        return self::SUCCESS;
    }
}
