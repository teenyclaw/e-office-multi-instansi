<?php

namespace App\Services;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Notifications\DisposisiBaruNotification;
use App\Repositories\DisposisiRepository;
use Illuminate\Support\Facades\Auth;

class DisposisiService
{
    public function __construct(
        protected DisposisiRepository $repository,
    ) {}

    public function list(int $perPage, array $filters)
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function kirim(array $data): Disposisi
    {
        $data['from_user_id'] = Auth::id();

        /** @var Disposisi $disposisi */
        $disposisi = $this->repository->create($data);

        SuratMasuk::whereKey($data['surat_masuk_id'])->update(['status' => 'disposisi']);

        $penerima = User::find($data['to_user_id']);
        if ($penerima) {
            $penerima->notify(new DisposisiBaruNotification($disposisi));
        }

        return $disposisi;
    }

    public function tindakLanjut(int $id, array $data): Disposisi
    {
        $disposisi = $this->repository->findOrFail($id);
        $disposisi->update([
            'status_tindak_lanjut' => $data['status_tindak_lanjut'],
            'catatan' => $data['catatan'] ?? $disposisi->catatan,
            'ditindaklanjuti_at' => now(),
        ]);

        if ($data['status_tindak_lanjut'] === 'selesai') {
            $this->maybeCloseSurat($disposisi->surat_masuk_id);
        }

        return $disposisi;
    }

    protected function maybeCloseSurat(int $suratMasukId): void
    {
        $pending = Disposisi::where('surat_masuk_id', $suratMasukId)
            ->where('status_tindak_lanjut', '!=', 'selesai')
            ->exists();

        if (! $pending) {
            SuratMasuk::whereKey($suratMasukId)->update(['status' => 'selesai']);
        }
    }
}
