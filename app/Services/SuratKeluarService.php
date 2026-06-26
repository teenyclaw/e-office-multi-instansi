<?php

namespace App\Services;

use App\Models\Instansi;
use App\Models\KategoriSurat;
use App\Models\SuratKeluar;
use App\Repositories\SuratKeluarRepository;
use App\Support\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class SuratKeluarService
{
    public function __construct(
        protected SuratKeluarRepository $repository,
        protected NomorService $nomorService,
        protected Tenant $tenant,
    ) {}

    public function list(int $perPage, array $filters)
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function create(array $data, ?UploadedFile $file = null): SuratKeluar
    {
        $data['created_by'] = Auth::id();
        $data['status'] = $data['status'] ?? 'draft';

        /** @var SuratKeluar $surat */
        $surat = $this->repository->create($data);

        $surat->revisis()->create([
            'versi' => 1,
            'konten' => $data['isi'] ?? '',
            'catatan' => 'Draft awal',
            'created_by' => Auth::id(),
        ]);

        if ($file) {
            $this->attachFile($surat, $file);
        }

        return $surat;
    }

    public function update(int $id, array $data, ?UploadedFile $file = null): SuratKeluar
    {
        /** @var SuratKeluar $surat */
        $surat = $this->repository->findOrFail($id);

        $kontenBerubah = isset($data['isi']) && $data['isi'] !== $surat->isi;

        $surat->update($data);

        if ($kontenBerubah) {
            $versi = (int) $surat->revisis()->max('versi') + 1;
            $surat->revisis()->create([
                'versi' => $versi,
                'konten' => $data['isi'],
                'catatan' => $data['catatan_revisi'] ?? "Revisi ke-{$versi}",
                'created_by' => Auth::id(),
            ]);
        }

        if ($file) {
            $this->attachFile($surat, $file);
        }

        return $surat->refresh();
    }

    public function tandatangani(int $id): SuratKeluar
    {
        /** @var SuratKeluar $surat */
        $surat = $this->repository->findOrFail($id);

        if (! $surat->nomor_surat) {
            $instansi = Instansi::withoutGlobalScopes()->find($surat->instansi_id);
            $kategori = $surat->kategori_id ? KategoriSurat::find($surat->kategori_id) : null;
            $surat->nomor_surat = $this->nomorService->next($instansi, $kategori, 'keluar');
        }

        $surat->status = 'ditandatangani';
        $surat->ttd_oleh = Auth::id();
        $surat->ditandatangani_at = now();
        $surat->tanggal_surat = $surat->tanggal_surat ?? now();
        $surat->save();

        return $surat;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    protected function attachFile(SuratKeluar $surat, UploadedFile $file): void
    {
        $path = $file->store('surat-keluar', 'public');

        $surat->lampirans()->create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
