<?php

namespace App\Http\Controllers;

use App\Exports\DatabaseAnggotaExport;
use App\Models\Anggota;
use App\Services\AnggotaService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class AnggotaController extends Controller
{
    public function index()
    {
        // TODO Fase 4: data anggota diambil dari database (Livewire DaftarAnggota).
        if (request()->routeIs('sekretaris.anggota.*')) {
            return view('sekretaris.anggota.index');
        }

        return view('admin.anggota.index');
    }

    public function export()
    {
        return Excel::download(
            new DatabaseAnggotaExport(
                (string) request()->query('search', ''),
                (string) request()->query('fakultas', ''),
                (string) request()->query('prodi', '')
            ),
            'Database_Anggota_UKM.xlsx'
        );
    }

    /**
     * Unduh foto profil anggota (mendukung foto_base64 maupun path storage/public).
     */
    public function downloadFoto(Anggota $anggota)
    {
        $kandidatBase64 = [
            trim((string) $anggota->foto_base64),
            trim((string) $anggota->foto_dobok),
        ];

        foreach ($kandidatBase64 as $dataUri) {
            if ($dataUri === '' || ! preg_match('#^data:(image/[a-zA-Z0-9+.-]+);base64,(.+)$#s', $dataUri, $match)) {
                continue;
            }

            $binary = base64_decode($match[2], true);

            if ($binary === false || $binary === '') {
                continue;
            }

            $mime = strtolower($match[1]);
            $ext = match ($mime) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
                default => 'jpg',
            };
            $filename = $this->namaFileDokumen($anggota, 'Foto', $ext);

            return response()->streamDownload(function () use ($binary) {
                echo $binary;
            }, $filename, [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        $pathFoto = app(AnggotaService::class)->resolveFotoPath($anggota->foto_dobok);

        abort_unless($pathFoto !== null && is_file($pathFoto), 404, 'Foto anggota tidak ditemukan.');

        $mime = File::mimeType($pathFoto) ?: 'image/jpeg';
        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => strtolower(pathinfo($pathFoto, PATHINFO_EXTENSION)) ?: 'jpg',
        };

        return response()->download($pathFoto, $this->namaFileDokumen($anggota, 'Foto', $ext), [
            'Content-Type' => $mime,
        ]);
    }

    /**
     * Tampilkan preview inline dokumen BPJSTK/KTM (khusus Sekretaris).
     */
    public function previewDokumen(Anggota $anggota, string $jenis)
    {
        [$path, $prefix] = $this->resolveDokumen($anggota, $jenis);
        $fullPath = Storage::disk('public')->path($path);

        abort_unless(is_file($fullPath), 404, 'Dokumen anggota tidak ditemukan.');

        $mime = File::mimeType($fullPath) ?: $this->mimeDokumen($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$this->namaFileDokumen($anggota, $prefix, $ext).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Unduh dokumen BPJSTK/KTM dengan nama rapi (khusus Sekretaris).
     */
    public function downloadDokumen(Anggota $anggota, string $jenis)
    {
        [$path, $prefix] = $this->resolveDokumen($anggota, $jenis);
        $fullPath = Storage::disk('public')->path($path);

        abort_unless(is_file($fullPath), 404, 'Dokumen anggota tidak ditemukan.');

        $mime = File::mimeType($fullPath) ?: $this->mimeDokumen($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'pdf';

        return response()->download($fullPath, $this->namaFileDokumen($anggota, $prefix, $ext), [
            'Content-Type' => $mime,
        ]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveDokumen(Anggota $anggota, string $jenis): array
    {
        $jenis = strtolower(trim($jenis));

        if ($jenis === 'bpjstk') {
            $rawPath = (string) $anggota->bpjstk_path;
            $prefix = 'BPJSTK';
        } elseif ($jenis === 'ktm') {
            $rawPath = (string) $anggota->ktm_path;
            $prefix = 'KTM';
        } else {
            abort(404, 'Jenis dokumen tidak valid.');
        }

        $path = ltrim(str_replace('\\', '/', trim($rawPath)), '/');
        $path = preg_replace('#^(public/|storage/)#', '', $path);

        abort_if($path === '' || $path === null, 404, 'Dokumen anggota tidak ditemukan.');

        return [$path, $prefix];
    }

    private function namaFileDokumen(Anggota $anggota, string $prefix, string $extension): string
    {
        $nama = preg_replace('/[^A-Za-z0-9]+/', '_', Str::ascii((string) $anggota->nama_lengkap));
        $nama = trim((string) $nama, '_') ?: 'Anggota';
        $nim = preg_replace('/[^A-Za-z0-9]+/', '', (string) $anggota->nim) ?: (string) $anggota->id_anggota;
        $ext = ltrim(trim((string) $extension), '.');

        return $prefix.'_'.$nim.'_'.$nama.($ext !== '' ? '.'.$ext : '');
    }

    private function mimeDokumen(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'application/octet-stream',
        };
    }
}
