<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisposisiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'surat_masuk_id' => $this->surat_masuk_id,
            'perihal' => $this->whenLoaded('suratMasuk', fn () => $this->suratMasuk?->perihal),
            'dari' => $this->whenLoaded('pengirim', fn () => $this->pengirim?->name),
            'kepada' => $this->whenLoaded('penerima', fn () => $this->penerima?->name),
            'catatan' => $this->catatan,
            'prioritas' => $this->prioritas,
            'deadline' => $this->deadline?->toDateString(),
            'status_tindak_lanjut' => $this->status_tindak_lanjut,
            'created_at' => $this->created_at,
        ];
    }
}
