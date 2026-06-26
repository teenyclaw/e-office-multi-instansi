<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratKeluarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_surat' => $this->nomor_surat,
            'tujuan' => $this->tujuan,
            'perihal' => $this->perihal,
            'status' => $this->status,
            'kategori' => $this->whenLoaded('kategori', fn () => $this->kategori?->nama),
            'penandatangan' => $this->whenLoaded('penandatangan', fn () => $this->penandatangan?->name),
            'ditandatangani_at' => $this->ditandatangani_at,
            'created_at' => $this->created_at,
        ];
    }
}
