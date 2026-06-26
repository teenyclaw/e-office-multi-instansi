<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuratMasukRequest;
use App\Models\KategoriSurat;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Services\SuratMasukService;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function __construct(protected SuratMasukService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'kategori_id', 'tahun']);
        $surat = $this->service->list(10, $filters);
        $kategoris = KategoriSurat::where('is_active', true)->get();

        return view('surat-masuk.index', compact('surat', 'kategoris', 'filters'));
    }

    public function create()
    {
        $kategoris = KategoriSurat::where('is_active', true)->get();

        return view('surat-masuk.create', compact('kategoris'));
    }

    public function store(SuratMasukRequest $request)
    {
        $this->service->create($request->validated(), $request->file('file'));

        return redirect()->route('surat-masuk.index')->with('success', 'Surat masuk berhasil dicatat.');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        $suratMasuk->load(['kategori', 'pembuat', 'lampirans', 'disposisis.pengirim', 'disposisis.penerima']);
        $penerimaDisposisi = User::whereNotNull('instansi_id')
            ->where('instansi_id', $suratMasuk->instansi_id)
            ->where('id', '!=', auth()->id())
            ->get();

        return view('surat-masuk.show', compact('suratMasuk', 'penerimaDisposisi'));
    }

    public function edit(SuratMasuk $suratMasuk)
    {
        $kategoris = KategoriSurat::where('is_active', true)->get();

        return view('surat-masuk.edit', compact('suratMasuk', 'kategoris'));
    }

    public function update(SuratMasukRequest $request, SuratMasuk $suratMasuk)
    {
        $this->service->update($suratMasuk->id, $request->validated(), $request->file('file'));

        return redirect()->route('surat-masuk.show', $suratMasuk)->with('success', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        $this->service->delete($suratMasuk->id);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat masuk berhasil dihapus.');
    }
}
