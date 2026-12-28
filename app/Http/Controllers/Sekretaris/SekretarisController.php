<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\NotulensiArsip;
use App\Models\PengaturanProfil;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SekretarisController extends Controller
{
    public function index()
    {
        return view('sekretaris.index', [
            'incomingLetters' => SuratMasuk::latest()->get(),
            'outgoingLetters' => SuratKeluar::latest()->get(),
            'archives'        => NotulensiArsip::latest()->get(),
        ]);
    }

    // ==================== SURAT MASUK ====================
    public function storeIncoming(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'      => 'required|string|max:255',
            'tanggal_masuk'    => 'required|date',
            'tanggal_kegiatan' => 'required|date',
            'pengirim'         => 'required|string|max:255',
            'isi_surat'        => 'required|string',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/surat-masuk', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);
        $data['created_by'] = Auth::id();

        $item = SuratMasuk::create($data);
        return response()->json($item, 201);
    }

    public function updateIncoming(Request $request, SuratMasuk $suratMasuk)
    {
        $data = $request->validate([
            'nomor_surat'      => 'required|string|max:255',
            'tanggal_masuk'    => 'required|date',
            'tanggal_kegiatan' => 'required|date',
            'pengirim'         => 'required|string|max:255',
            'isi_surat'        => 'required|string',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            if ($suratMasuk->file_path) {
                Storage::disk('public')->delete($suratMasuk->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/surat-masuk', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);

        $suratMasuk->update($data);
        return response()->json($suratMasuk, 200);
    }

    public function destroyIncoming(SuratMasuk $suratMasuk)
    {
        if ($suratMasuk->file_path) {
            Storage::disk('public')->delete($suratMasuk->file_path);
        }
        $suratMasuk->delete();
        return response()->json(['message' => 'Surat masuk dihapus']);
    }

    // ==================== SURAT KELUAR ====================
    public function storeOutgoing(Request $request)
    {
        $data = $request->validate([
            'kode_surat'    => 'required|string|max:5',
            'divisi'        => 'required|string|max:50',
            'nomor_surat'   => 'required|string|max:255|unique:surat_keluar,nomor_surat',
            'jenis_surat'   => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'keterangan'    => 'required|string',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/surat-keluar', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);
        $data['created_by'] = Auth::id();

        $item = SuratKeluar::create($data);
        return response()->json($item, 201);
    }

    public function updateOutgoing(Request $request, SuratKeluar $suratKeluar)
    {
        $data = $request->validate([
            'kode_surat'    => 'required|string|max:5',
            'divisi'        => 'required|string|max:50',
            'nomor_surat'   => 'required|string|max:255|unique:surat_keluar,nomor_surat,' . $suratKeluar->id,
            'jenis_surat'   => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'keterangan'    => 'required|string',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            if ($suratKeluar->file_path) {
                Storage::disk('public')->delete($suratKeluar->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/surat-keluar', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);

        $suratKeluar->update($data);
        return response()->json($suratKeluar, 200);
    }

    public function destroyOutgoing(SuratKeluar $suratKeluar)
    {
        if ($suratKeluar->file_path) {
            Storage::disk('public')->delete($suratKeluar->file_path);
        }
        $suratKeluar->delete();
        return response()->json(['message' => 'Surat keluar dihapus']);
    }

    // ==================== NOTULENSI & ARSIP ====================
    public function storeArchive(Request $request)
    {
        $data = $request->validate([
            'judul'         => 'required|string|max:255',
            'jenis_dokumen' => 'required|in:Notulensi Rapat,Proposal,LPJ,SK & Dokumen Lain',
            'tanggal'       => 'required|date',
            'ringkasan'     => 'nullable|string',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/arsip', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);
        $data['created_by'] = Auth::id();

        $item = NotulensiArsip::create($data);
        return response()->json($item, 201);
    }

    public function updateArchive(Request $request, NotulensiArsip $notulensiArsip)
    {
        $data = $request->validate([
            'judul'         => 'required|string|max:255',
            'jenis_dokumen' => 'required|in:Notulensi Rapat,Proposal,LPJ,SK & Dokumen Lain',
            'tanggal'       => 'required|date',
            'ringkasan'     => 'nullable|string',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            if ($notulensiArsip->file_path) {
                Storage::disk('public')->delete($notulensiArsip->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('sekretaris/arsip', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);

        $notulensiArsip->update($data);
        return response()->json($notulensiArsip, 200);
    }

    public function destroyArchive(NotulensiArsip $notulensiArsip)
    {
        if ($notulensiArsip->file_path) {
            Storage::disk('public')->delete($notulensiArsip->file_path);
        }
        $notulensiArsip->delete();
        return response()->json(['message' => 'Arsip dihapus']);
    }

    // ==================== GENERATOR SURAT RESMI ====================
    public function generatorSurat()
    {
        $profil = PengaturanProfil::instance();

        $members = Anggota::with('programStudi')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn (Anggota $anggota) => [
                'nama' => $anggota->nama_lengkap,
                'nim' => $anggota->nim,
                'prodi' => $anggota->programStudi?->nama_prodi ?? '',
            ])
            ->values();

        return view('sekretaris.generator-surat', [
            'profil'              => $profil,
            'logoUnitUrl'         => $profil->logoUnitUrl(),
            'logoUniversitasUrl'  => PengaturanProfil::resolveStorageUrl($profil->logo_universitas),
            'namaUnitKegiatan'    => $profil->nama_unit_kegiatan ?: 'UKM Taekwondo',
            'namaUniversitas'     => $profil->nama_universitas ?: 'Universitas Ahmad Dahlan',
            'alamatSekretariat'   => $profil->alamat_sekretariat ?: '',
            'members'             => $members,
        ]);
    }
}
