<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuratKeluarRequest;
use App\Models\Instansi;
use App\Models\KategoriSurat;
use App\Models\SuratKeluar;
use App\Models\TemplateSurat;
use App\Services\SuratKeluarService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    public function __construct(protected SuratKeluarService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'kategori_id', 'tahun']);
        $surat = $this->service->list(10, $filters);
        $kategoris = KategoriSurat::where('is_active', true)->get();

        return view('surat-keluar.index', compact('surat', 'kategoris', 'filters'));
    }

    public function create()
    {
        return view('surat-keluar.create', $this->formData());
    }

    public function store(SuratKeluarRequest $request)
    {
        $surat = $this->service->create($request->validated(), $request->file('file'));

        return redirect()->route('surat-keluar.show', $surat)->with('success', 'Surat keluar berhasil dibuat.');
    }

    public function show(SuratKeluar $suratKeluar)
    {
        $suratKeluar->load(['kategori', 'template', 'pembuat', 'penandatangan', 'revisis.pembuat', 'lampirans']);

        return view('surat-keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar)
    {
        return view('surat-keluar.edit', array_merge($this->formData(), ['suratKeluar' => $suratKeluar]));
    }

    public function update(SuratKeluarRequest $request, SuratKeluar $suratKeluar)
    {
        $this->service->update($suratKeluar->id, $request->validated(), $request->file('file'));

        return redirect()->route('surat-keluar.show', $suratKeluar)->with('success', 'Surat keluar berhasil diperbarui.');
    }

    public function tandatangani(SuratKeluar $suratKeluar)
    {
        $this->service->tandatangani($suratKeluar->id);

        return back()->with('success', 'Surat berhasil ditandatangani dan diberi nomor.');
    }

    public function destroy(SuratKeluar $suratKeluar)
    {
        $this->service->delete($suratKeluar->id);

        return redirect()->route('surat-keluar.index')->with('success', 'Surat keluar berhasil dihapus.');
    }

    public function cetak(SuratKeluar $suratKeluar)
    {
        $suratKeluar->load(['kategori', 'template', 'penandatangan']);
        $instansi = Instansi::withoutGlobalScopes()->find($suratKeluar->instansi_id);

        $pdf = Pdf::loadView('surat-keluar.pdf', compact('suratKeluar', 'instansi'));

        return $pdf->stream('surat-'.($suratKeluar->nomor_surat ? str_replace(['/', '\\'], '-', $suratKeluar->nomor_surat) : $suratKeluar->id).'.pdf');
    }

    protected function formData(): array
    {
        $kategoris = KategoriSurat::where('is_active', true)->get();
        $templates = TemplateSurat::where('is_active', true)->get();

        return compact('kategoris', 'templates');
    }
}
