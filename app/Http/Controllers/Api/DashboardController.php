<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return response()->json([
            'surat_masuk' => SuratMasuk::count(),
            'surat_keluar' => SuratKeluar::count(),
            'belum_diproses' => SuratMasuk::where('status', 'baru')->count(),
            'disposisi_aktif' => Disposisi::where('status_tindak_lanjut', '!=', 'selesai')->count(),
        ]);
    }
}
