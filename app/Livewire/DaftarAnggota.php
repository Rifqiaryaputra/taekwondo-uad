<?php

namespace App\Livewire;

use App\Exports\DatabaseAnggotaExport;
use App\Imports\AnggotaImport;
use App\Models\Anggota;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Services\AnggotaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class DaftarAnggota extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Locked]
    public bool $sekretarisContext = false;

    public string $search = '';

    public string $fakultasFilter = '';

    public string $prodiFilter = '';

    public int $perPage = 5;

    public bool $showForm = false;

    public bool $showView = false;

    public bool $showDelete = false;

    public bool $showImport = false;

    public $importFile;

    public ?int $editingId = null;

    public ?int $viewingId = null;

    public ?int $deletingId = null;

    public string $nama = '';

    public string $nim = '';

    public string $tglLahir = '';

    public string $jk = '';

    public string $wa = '';

    public string $fakultas_id = '';

    public string $program_studi_id = '';

    public string $bpjs = '';

    public string $status_anggota = Anggota::STATUS_AKTIF;

    public ?string $fotoLama = null;

    public ?string $foto_cropped_base64 = null;

    public $foto;

    public string $bpjstkNomor = '';

    public $bpjstkBerkas;

    public $ktmBerkas;

    public ?string $bpjstkLama = null;

    public ?string $ktmLama = null;

    public function mount(): void
    {
        $this->sekretarisContext = auth()->user()?->role === 'sekretaris'
            || request()->routeIs('sekretaris.*');
    }

    public function updatedFakultasId(): void
    {
        $this->program_studi_id = '';
    }

    private function canManageAnggota(): bool
    {
        return auth()->user()?->role === 'sekretaris' || $this->sekretarisContext;
    }

    private function ensureCanManage(): void
    {
        abort_unless($this->canManageAnggota(), 403);
    }

    /**
     * Dokumen pribadi (BPJSTK & KTM) hanya boleh dikelola dari konteks
     * Sekretaris oleh role admin/sekretaris, bukan dari halaman absensi.
     */
    private function canManageDokumen(): bool
    {
        $user = auth()->user();

        return $this->sekretarisContext
            && $user !== null
            && in_array($user->role, ['admin', 'sekretaris'], true);
    }

    private function ensureCanManageDokumen(): void
    {
        abort_unless($this->canManageDokumen(), 403);
    }

    protected function filteredQuery(): Builder
    {
        $search = strtolower(trim($this->search));

        return Anggota::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(nim) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(id_anggota) LIKE ?', ["%{$search}%"]);
                });
            })
            ->when($this->fakultasFilter !== '', fn ($query) => $query->where('fakultas_id', $this->fakultasFilter))
            ->when($this->prodiFilter !== '', fn ($query) => $query->where('program_studi_id', $this->prodiFilter));
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFakultasFilter(): void
    {
        $this->prodiFilter = '';
        $this->resetPage();
    }

    public function updatedProdiFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'fakultasFilter', 'prodiFilter']);
        $this->resetPage();
    }

    #[On('tambahAnggota')]
    public function openForm(int $id = 0): void
    {
        $this->ensureCanManage();
        $this->resetForm();
        $this->foto = null;
        $this->fotoLama = null;
        $this->foto_cropped_base64 = null;
        $this->editingId = $id > 0 ? $id : null;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->ensureCanManage();
        $item = Anggota::findOrFail($id);

        $this->resetForm();
        $this->foto = null;
        $this->fotoLama = $item->foto_url;
        $this->foto_cropped_base64 = null;
        $this->editingId = $item->id;
        $this->nama = $item->nama_lengkap;
        $this->nim = $item->nim;
        $this->tglLahir = $item->tanggal_lahir?->format('Y-m-d') ?? '';
        $this->jk = $item->jenis_kelamin;
        $this->wa = $item->no_whatsapp ?? '';
        $this->fakultas_id = (string) $item->fakultas_id;
        $this->program_studi_id = (string) $item->program_studi_id;
        $this->bpjs = $item->no_bpjs ?? '';
        $this->bpjstkNomor = $item->bpjstk_nomor ?? '';
        $this->bpjstkLama = $this->canManageDokumen() ? $item->bpjstk_path : null;
        $this->ktmLama = $this->canManageDokumen() ? $item->ktm_path : null;
        $this->bpjstkBerkas = null;
        $this->ktmBerkas = null;
        $this->status_anggota = $item->status_anggota ?? Anggota::STATUS_AKTIF;
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->resetForm();
        $this->foto = null;
        $this->fotoLama = null;
        $this->foto_cropped_base64 = null;
    }

    public function save(): void
    {
        $this->ensureCanManage();
        $this->nama = ucwords(trim($this->nama));
        $this->wa = trim($this->wa);

        $isEdit = $this->editingId !== null;

        $rules = [
            'nama' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\']+$/'],
            'nim' => ['required', 'numeric', 'digits:10', Rule::unique('anggota', 'nim')->ignore($this->editingId)],
            'bpjs' => ['nullable', 'string', 'max:50'],
            'bpjstkNomor' => ['nullable', 'string', 'max:50'],
            'bpjstkBerkas' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'ktmBerkas' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'status_anggota' => ['required', Rule::in(Anggota::statusList())],
            'foto' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'foto_cropped_base64' => ['nullable', 'string', 'max:2000000', function (string $attribute, mixed $value, \Closure $fail) {
                if (filled($value) && ! preg_match('#^data:image/jpeg;base64,[A-Za-z0-9+/=]+$#', $value)) {
                    $fail('Format foto hasil crop tidak valid.');
                }
            }],
        ];

        if ($isEdit) {
            $rules['tglLahir'] = ['nullable', Rule::when($this->tglLahir !== '', ['date'])];
            $rules['jk'] = ['nullable', Rule::when($this->jk !== '', [Rule::in(['L', 'P'])])];
            $rules['wa'] = ['nullable', Rule::when($this->wa !== '', ['numeric', 'starts_with:62', 'digits_between:10,15'])];
            $rules['fakultas_id'] = ['nullable', Rule::when($this->fakultas_id !== '', ['integer', Rule::exists('fakultas', 'id')])];
            $rules['program_studi_id'] = ['nullable', Rule::when($this->program_studi_id !== '', ['integer', Rule::exists('program_studi', 'id')->where('fakultas_id', (int) $this->fakultas_id)])];
        } else {
            $rules['tglLahir'] = ['required', 'date'];
            $rules['jk'] = ['required', Rule::in(['L', 'P'])];
            $rules['wa'] = ['required', 'numeric', 'starts_with:62', 'digits_between:10,15'];
            $rules['fakultas_id'] = ['required', 'integer', Rule::exists('fakultas', 'id')];
            $rules['program_studi_id'] = ['required', 'integer', Rule::exists('program_studi', 'id')->where('fakultas_id', (int) $this->fakultas_id)];
        }

        $this->validate($rules);

        $service = app(AnggotaService::class);

        try {
            DB::transaction(function () use ($service) {
                if ($this->editingId) {
                    $this->updateAnggota($service);
                } else {
                    $this->createAnggota($service);
                }
            });
        } catch (\Throwable $e) {
            $this->notify($e->getMessage(), 'Gagal', 'error');

            return;
        }

        $this->closeForm();

        if (! $isEdit) {
            $this->resetPage();
        }

        $this->notify('Data anggota berhasil disimpan.');
    }

    private function createAnggota(AnggotaService $service): void
    {
        $idAnggota = $service->generateIdAnggota($this->nim);
        $qrCode = $service->generateQrCode($idAnggota);

        $fotoBase64 = filled($this->foto_cropped_base64)
            ? $this->foto_cropped_base64
            : ($this->foto ? $service->storeFotoBase64($this->foto) : null);

        $anggota = Anggota::create([
            'id_anggota' => $idAnggota,
            'nama_lengkap' => $this->nama,
            'nim' => $this->nim,
            'tanggal_lahir' => $this->tglLahir,
            'jenis_kelamin' => $this->jk,
            'no_whatsapp' => $this->wa,
            'fakultas_id' => (int) $this->fakultas_id,
            'program_studi_id' => (int) $this->program_studi_id,
            'no_bpjs' => $this->bpjs !== '' ? $this->bpjs : null,
            'status_anggota' => $this->status_anggota,
            'qr_code' => $qrCode,
            'foto_base64' => $fotoBase64,
        ]);

        $service->createUser($anggota);
        $this->simpanDokumenAnggota($anggota);
    }

    private function updateAnggota(AnggotaService $service): void
    {
        $anggota = Anggota::findOrFail($this->editingId);
        $nimBerubah = $anggota->nim !== $this->nim;

        if ($nimBerubah && $anggota->user) {
            // Akun login sinkron dengan NIM baru; id_anggota & QR tetap.
            $anggota->user->update([
                'name' => $this->nama,
                'email' => $this->nim.'@webmail.uad.ac.id',
                'password' => Hash::make($this->nim),
            ]);
        }

        $anggota->nim = $this->nim;
        $anggota->nama_lengkap = $this->nama;
        $anggota->tanggal_lahir = $this->tglLahir !== '' ? $this->tglLahir : null;
        $anggota->jenis_kelamin = $this->jk !== '' ? $this->jk : null;
        $anggota->no_whatsapp = $this->wa !== '' ? $this->wa : null;
        $anggota->fakultas_id = $this->fakultas_id !== '' ? (int) $this->fakultas_id : null;
        $anggota->program_studi_id = $this->program_studi_id !== '' ? (int) $this->program_studi_id : null;
        $anggota->no_bpjs = $this->bpjs !== '' ? $this->bpjs : null;
        $anggota->status_anggota = $this->status_anggota;

        if (filled($this->foto_cropped_base64)) {
            $anggota->foto_base64 = $this->foto_cropped_base64;
        } elseif ($this->foto) {
            $anggota->foto_base64 = $service->storeFotoBase64($this->foto);
        }

        $anggota->save();
        $this->simpanDokumenAnggota($anggota);
    }

    private function simpanDokumenAnggota(Anggota $anggota): void
    {
        if (! $this->canManageDokumen()) {
            return;
        }

        $nomor = trim($this->bpjstkNomor);
        $anggota->bpjstk_nomor = $nomor !== '' ? $nomor : null;

        if ($this->bpjstkBerkas instanceof UploadedFile) {
            $oldPath = $anggota->bpjstk_path;
            $anggota->bpjstk_path = $this->storeDokumenAnggota($this->bpjstkBerkas, 'bpjstk', $anggota->id_anggota ?: (string) $anggota->id);

            if ($oldPath && $oldPath !== $anggota->bpjstk_path) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        if ($this->ktmBerkas instanceof UploadedFile) {
            $oldPath = $anggota->ktm_path;
            $anggota->ktm_path = $this->storeDokumenAnggota($this->ktmBerkas, 'ktm', $anggota->id_anggota ?: (string) $anggota->id);

            if ($oldPath && $oldPath !== $anggota->ktm_path) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $anggota->save();
    }

    private function storeDokumenAnggota(UploadedFile $file, string $folder, string $prefix): string
    {
        $extension = strtolower((string) ($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg'));

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
            $extension = 'jpg';
        }

        $safePrefix = preg_replace('/[^A-Za-z0-9\-_]+/', '_', $prefix) ?: 'anggota';
        $filename = $safePrefix.'_'.now()->timestamp.'_'.Str::lower(Str::random(8)).'.'.$extension;
        $path = $file->storeAs('dokumen-anggota/'.$folder, $filename, 'public');

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('Gagal menyimpan file dokumen anggota.');
        }

        return $path;
    }

    public function hapusDokumen(string $jenis): void
    {
        $this->ensureCanManageDokumen();

        if (! in_array($jenis, ['bpjstk', 'ktm'], true)) {
            return;
        }

        $anggotaId = $this->editingId ?? $this->viewingId;

        if (! $anggotaId) {
            return;
        }

        $anggota = Anggota::findOrFail($anggotaId);
        $kolom = $jenis === 'bpjstk' ? 'bpjstk_path' : 'ktm_path';
        $path = $anggota->{$kolom};

        if (filled($path)) {
            Storage::disk('public')->delete($path);
            $anggota->{$kolom} = null;
            $anggota->save();
        }

        if ($jenis === 'bpjstk') {
            $this->bpjstkLama = null;
            $this->bpjstkBerkas = null;
        } else {
            $this->ktmLama = null;
            $this->ktmBerkas = null;
        }

        $this->notify($jenis === 'bpjstk' ? 'File BPJSTK berhasil dihapus.' : 'File KTM berhasil dihapus.');
    }

    public function openView(int $id): void
    {
        $this->viewingId = $id;
        $this->showView = true;
    }

    public function closeView(): void
    {
        $this->showView = false;
        $this->viewingId = null;
    }

    public function openDelete(int $id): void
    {
        $this->ensureCanManage();
        $this->deletingId = $id;
        $this->showDelete = true;
    }

    public function closeDelete(): void
    {
        $this->showDelete = false;
        $this->deletingId = null;
    }

    public function confirmDelete(): void
    {
        $this->ensureCanManage();
        $service = app(AnggotaService::class);
        $anggota = Anggota::find($this->deletingId);

        if ($anggota) {
            $service->deleteFile($anggota->qr_code);
            if ($anggota->foto_dobok) {
                $service->deleteFile($anggota->foto_dobok);
            }
            foreach (['bpjstk_path', 'ktm_path'] as $kolomDokumen) {
                if (filled($anggota->{$kolomDokumen})) {
                    Storage::disk('public')->delete($anggota->{$kolomDokumen});
                }
            }
            $anggota->delete();
        }

        $this->closeDelete();
        $this->resetPage();
        $this->notify('Data anggota berhasil dihapus.');
    }

    public function viewingMember(): ?Anggota
    {
        return $this->viewingId ? Anggota::find($this->viewingId) : null;
    }

    public function deletingMember(): ?Anggota
    {
        return $this->deletingId ? Anggota::find($this->deletingId) : null;
    }

    /**
     * Tandai data yang belum lengkap (hasil import dsb.) agar ditampilkan badge di tabel.
     */
    public function isIncomplete(Anggota $member): bool
    {
        $prodiValid = $member->programStudi !== null;
        $wa = (string) $member->no_whatsapp;

        $waValid = preg_match('/^62\d{8,13}$/', $wa) === 1;

        return ! $prodiValid || ! $waValid;
    }

    #[On('exportAnggota')]
    public function export()
    {
        return Excel::download(
            new DatabaseAnggotaExport($this->search, $this->fakultasFilter, $this->prodiFilter),
            'Database_Anggota_UKM.xlsx'
        );
    }

    #[On('importAnggota')]
    public function openImport(): void
    {
        $this->ensureCanManage();
        $this->showImport = true;
        $this->importFile = null;
    }

    public function closeImport(): void
    {
        $this->showImport = false;
        $this->importFile = null;
    }

    public function import(): void
    {
        $this->ensureCanManage();
        $this->validate([
            'importFile' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $extension = $this->importFile->getClientOriginalExtension() ?: 'xlsx';
        $path = $this->importFile->storeAs('imports', 'anggota-'.now()->timestamp.'.'.$extension, 'local');

        try {
            $import = new AnggotaImport;
            Excel::import($import, $path, 'local');

            $this->notify('Import selesai: '.$import->getImported().' anggota ditambahkan, '.$import->getSkipped().' dilewati.');
        } catch (\Throwable $e) {
            $this->notify('Import gagal: '.$e->getMessage(), 'Gagal', 'error');
        } finally {
            File::delete(storage_path('app/private/'.$path));
        }

        $this->closeImport();
        $this->resetPage();
    }

    private function notify(string $message, string $title = 'Berhasil', string $type = 'success'): void
    {
        $this->dispatch('toast', title: $title, message: $message, type: $type);
        $this->dispatch('notify', message: $message, type: $type);
    }

    private function resetForm(): void
    {
        $this->nama = '';
        $this->nim = '';
        $this->tglLahir = '';
        $this->jk = '';
        $this->wa = '';
        $this->fakultas_id = '';
        $this->program_studi_id = '';
        $this->bpjs = '';
        $this->bpjstkNomor = '';
        $this->bpjstkBerkas = null;
        $this->ktmBerkas = null;
        $this->bpjstkLama = null;
        $this->ktmLama = null;
        $this->status_anggota = Anggota::STATUS_AKTIF;
    }

    public function render()
    {
        return view('livewire.daftar-anggota', [
            'members' => $this->filteredQuery()->orderBy('id_anggota')->paginate($this->perPage),
            'total' => $this->filteredQuery()->count(),
            'listFakultas' => Fakultas::all(),
            'listProdi' => ProgramStudi::where('fakultas_id', $this->fakultas_id)->get(),
            'listProdiFilter' => $this->fakultasFilter !== ''
                ? ProgramStudi::where('fakultas_id', $this->fakultasFilter)->get()
                : ProgramStudi::all(),
            'canManage' => $this->canManageAnggota(),
            'canDokumen' => $this->canManageDokumen(),
        ]);
    }
}
