<?php

namespace App\Http\Controllers;

use App\Exports\GenericExport;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function suratMasuk(Request $request)
    {
        $data = $this->filterSuratMasuk($request)->get();

        return view('laporan.surat-masuk', ['data' => $data, 'filters' => $request->all()]);
    }

    public function suratKeluar(Request $request)
    {
        $data = $this->filterSuratKeluar($request)->get();

        return view('laporan.surat-keluar', ['data' => $data, 'filters' => $request->all()]);
    }

    public function disposisi(Request $request)
    {
        $data = Disposisi::with(['suratMasuk', 'pengirim', 'penerima'])
            ->when($request->status, fn ($q, $s) => $q->where('status_tindak_lanjut', $s))
            ->latest()->get();

        return view('laporan.disposisi', ['data' => $data, 'filters' => $request->all()]);
    }

    public function pengguna(Request $request)
    {
        $data = User::with('unit')->whereNotNull('instansi_id')->get();

        return view('laporan.pengguna', ['data' => $data]);
    }

    public function export(Request $request, string $jenis, string $format)
    {
        [$rows, $headings, $title] = $this->dataset($request, $jenis);

        if ($format === 'excel') {
            return Excel::download(new GenericExport($rows, $headings), "laporan-{$jenis}.xlsx");
        }

        $pdf = Pdf::loadView('laporan.pdf', compact('rows', 'headings', 'title'))->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$jenis}.pdf");
    }

    protected function dataset(Request $request, string $jenis): array
    {
        return match ($jenis) {
            'surat-keluar' => [
                $this->filterSuratKeluar($request)->get()->map(fn ($s) => [
                    $s->nomor_surat ?? '-', $s->perihal, $s->tujuan, $s->kategori?->nama ?? '-', $s->status,
                ]),
                ['Nomor Surat', 'Perihal', 'Tujuan', 'Kategori', 'Status'],
                'Laporan Surat Keluar',
            ],
            'disposisi' => [
                Disposisi::with(['suratMasuk', 'pengirim', 'penerima'])->latest()->get()->map(fn ($d) => [
                    $d->suratMasuk?->perihal, $d->pengirim?->name, $d->penerima?->name, $d->prioritas, $d->status_tindak_lanjut,
                ]),
                ['Perihal Surat', 'Dari', 'Kepada', 'Prioritas', 'Status'],
                'Laporan Disposisi',
            ],
            'pengguna' => [
                User::with('unit')->whereNotNull('instansi_id')->get()->map(fn ($u) => [
                    $u->name, $u->email, $u->jabatan, $u->unit?->nama ?? '-', $u->is_active ? 'Aktif' : 'Nonaktif',
                ]),
                ['Nama', 'Email', 'Jabatan', 'Unit', 'Status'],
                'Laporan Pengguna',
            ],
            default => [
                $this->filterSuratMasuk($request)->get()->map(fn ($s) => [
                    $s->nomor_agenda, $s->nomor_surat, $s->perihal, $s->asal_surat, $s->kategori?->nama ?? '-', $s->status,
                ]),
                ['No. Agenda', 'Nomor Surat', 'Perihal', 'Asal', 'Kategori', 'Status'],
                'Laporan Surat Masuk',
            ],
        };
    }

    protected function filterSuratMasuk(Request $request)
    {
        return SuratMasuk::with('kategori')
            ->when($request->tahun, fn ($q, $t) => $q->whereYear('tanggal_surat', $t))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest();
    }

    protected function filterSuratKeluar(Request $request)
    {
        return SuratKeluar::with('kategori')
            ->when($request->tahun, fn ($q, $t) => $q->whereYear('created_at', $t))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest();
    }
}
