<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use App\Models\Lampiran;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'masuk');
        $filters = $request->only(['search', 'tahun', 'kategori_id', 'status']);

        if ($jenis === 'keluar') {
            $query = SuratKeluar::with('kategori');
            $tglCol = 'tanggal_surat';
        } else {
            $query = SuratMasuk::with('kategori');
            $tglCol = 'tanggal_surat';
        }

        $query->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($x) => $x
            ->where('perihal', 'like', "%{$s}%")
            ->orWhere('nomor_surat', 'like', "%{$s}%")));
        $query->when($filters['tahun'] ?? null, fn ($q, $t) => $q->whereYear($tglCol, $t));
        $query->when($filters['kategori_id'] ?? null, fn ($q, $k) => $q->where('kategori_id', $k));
        $query->when($filters['status'] ?? null, fn ($q, $st) => $q->where('status', $st));

        $arsip = $query->latest()->paginate(12)->withQueryString();
        $kategoris = KategoriSurat::get();
        $tahunList = range(now()->year, now()->year - 9);

        return view('arsip.index', compact('arsip', 'kategoris', 'tahunList', 'jenis', 'filters'));
    }

    public function download(Lampiran $lampiran)
    {
        abort_unless(Storage::disk('public')->exists($lampiran->path), 404, 'File tidak ditemukan.');

        return Storage::disk('public')->download($lampiran->path, $lampiran->nama_file);
    }
}
