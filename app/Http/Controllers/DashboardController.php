<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $tahun = now()->year;

        $stats = [
            'surat_masuk' => SuratMasuk::count(),
            'surat_keluar' => SuratKeluar::count(),
            'belum_diproses' => SuratMasuk::where('status', 'baru')->count(),
            'disposisi_aktif' => Disposisi::where('status_tindak_lanjut', '!=', 'selesai')->count(),
        ];

        $chartMasuk = $this->monthlyCounts(SuratMasuk::query(), 'tanggal_diterima', $tahun);
        $chartKeluar = $this->monthlyCounts(SuratKeluar::query(), 'created_at', $tahun);

        $aktivitas = Activity::with('causer')->latest()->take(8)->get();

        $disposisiSaya = Disposisi::with('suratMasuk')
            ->where('to_user_id', Auth::id())
            ->where('status_tindak_lanjut', '!=', 'selesai')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'chartMasuk', 'chartKeluar', 'aktivitas', 'disposisiSaya', 'tahun'));
    }

    protected function monthlyCounts($query, string $column, int $tahun): array
    {
        $rows = $query->whereYear($column, $tahun)
            ->select(DB::raw("MONTH($column) as bulan"), DB::raw('COUNT(*) as total'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $rows[$i] ?? 0;
        }

        return $data;
    }
}
