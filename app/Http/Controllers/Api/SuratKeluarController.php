<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuratKeluarRequest;
use App\Http\Resources\SuratKeluarResource;
use App\Models\SuratKeluar;
use App\Services\SuratKeluarService;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    public function __construct(protected SuratKeluarService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'kategori_id', 'tahun']);

        return SuratKeluarResource::collection($this->service->list($request->integer('per_page', 15), $filters));
    }

    public function store(SuratKeluarRequest $request)
    {
        $surat = $this->service->create($request->validated(), $request->file('file'));

        return SuratKeluarResource::make($surat)->response()->setStatusCode(201);
    }

    public function show(SuratKeluar $suratKeluar)
    {
        return SuratKeluarResource::make($suratKeluar->load(['kategori', 'penandatangan']));
    }

    public function tandatangani(SuratKeluar $suratKeluar)
    {
        return SuratKeluarResource::make($this->service->tandatangani($suratKeluar->id));
    }
}
