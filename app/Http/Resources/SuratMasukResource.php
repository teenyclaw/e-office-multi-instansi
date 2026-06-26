<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratMasukResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_agenda' => $this->nomor_agenda,
            'nomor_surat' => $this->nomor_surat,
            'asal_surat' => $this->asal_surat,
            'perihal' => $this->perihal,
            'ringkasan' => $this->ringkasan,
            'tanggal_surat' => $this->tanggal_surat?->toDateString(),
            'tanggal_diterima' => $this->tanggal_diterima?->toDateString(),
            'status' => $this->status,
            'kategori' => $this->whenLoaded('kategori', fn () => $this->kategori?->nama),
            'pembuat' => $this->whenLoaded('pembuat', fn () => $this->pembuat?->name),
            'created_at' => $this->created_at,
        ];
    }
}
