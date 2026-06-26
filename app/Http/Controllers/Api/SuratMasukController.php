<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuratMasukRequest;
use App\Http\Resources\SuratMasukResource;
use App\Models\SuratMasuk;
use App\Services\SuratMasukService;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function __construct(protected SuratMasukService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'kategori_id', 'tahun']);

        return SuratMasukResource::collection($this->service->list($request->integer('per_page', 15), $filters));
    }

    public function store(SuratMasukRequest $request)
    {
        $surat = $this->service->create($request->validated(), $request->file('file'));

        return SuratMasukResource::make($surat)->response()->setStatusCode(201);
    }

    public function show(SuratMasuk $suratMasuk)
    {
        return SuratMasukResource::make($suratMasuk->load(['kategori', 'pembuat']));
    }

    public function update(SuratMasukRequest $request, SuratMasuk $suratMasuk)
    {
        $surat = $this->service->update($suratMasuk->id, $request->validated(), $request->file('file'));

        return SuratMasukResource::make($surat);
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        $this->service->delete($suratMasuk->id);

        return response()->json(['message' => 'Surat masuk dihapus.']);
    }
}
