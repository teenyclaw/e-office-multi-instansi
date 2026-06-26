<?php

namespace App\Services;

use App\Models\SuratMasuk;
use App\Models\User;
use App\Notifications\SuratMasukBaruNotification;
use App\Repositories\SuratMasukRepository;
use App\Support\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class SuratMasukService
{
    public function __construct(
        protected SuratMasukRepository $repository,
        protected Tenant $tenant,
    ) {}

    public function list(int $perPage, array $filters)
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function create(array $data, ?UploadedFile $file = null): SuratMasuk
    {
        $data['nomor_agenda'] = $this->nextAgenda();
        $data['created_by'] = Auth::id();

        /** @var SuratMasuk $surat */
        $surat = $this->repository->create($data);

        if ($file) {
            $this->attachFile($surat, $file);
        }

        $this->notifyPimpinan($surat);

        return $surat;
    }

    public function update(int $id, array $data, ?UploadedFile $file = null): SuratMasuk
    {
        $surat = $this->repository->update($id, $data);

        if ($file) {
            $this->attachFile($surat, $file);
        }

        return $surat;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    protected function attachFile(SuratMasuk $surat, UploadedFile $file): void
    {
        $path = $file->store('surat-masuk', 'public');

        $surat->lampirans()->create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    protected function nextAgenda(): string
    {
        $tahun = now()->format('Y');
        $count = SuratMasuk::withTrashed()->whereYear('created_at', $tahun)->count() + 1;

        return sprintf('AG-%s-%04d', $tahun, $count);
    }

    protected function notifyPimpinan(SuratMasuk $surat): void
    {
        $penerima = User::role(['Pimpinan', 'Sekretaris'])
            ->where('instansi_id', $surat->instansi_id)
            ->get();

        if ($penerima->isNotEmpty()) {
            Notification::send($penerima, new SuratMasukBaruNotification($surat));
        }
    }
}
