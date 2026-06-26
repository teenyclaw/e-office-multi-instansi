<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Services\SettingService;
use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function __construct(
        protected Tenant $tenant,
        protected SettingService $settings,
    ) {}

    public function edit()
    {
        $instansi = $this->currentInstansi();
        if (! $instansi) {
            return redirect()->route('dashboard')->with('error', 'Pilih instansi terlebih dahulu untuk mengelola pengaturan.');
        }

        return view('pengaturan.instansi', compact('instansi'));
    }

    public function update(Request $request)
    {
        $instansi = $this->currentInstansi();
        abort_unless($instansi, 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email'],
            'website' => ['nullable', 'string', 'max:255'],
            'penomoran_format' => ['nullable', 'string', 'max:255'],
            'theme_color' => ['nullable', 'string', 'max:20'],
            'format_tanggal' => ['nullable', 'string', 'max:50'],
            'kop_surat' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($instansi->logo) {
                Storage::disk('public')->delete($instansi->logo);
            }
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $instansi->update($data);

        return back()->with('success', 'Pengaturan instansi berhasil disimpan.');
    }

    public function aplikasi()
    {
        $settings = $this->settings->all(null);

        return view('pengaturan.aplikasi', compact('settings'));
    }

    public function updateAplikasi(Request $request)
    {
        $data = $request->validate([
            'app_name' => ['nullable', 'string', 'max:255'],
            'app_theme' => ['nullable', 'string', 'max:20'],
            'format_tanggal' => ['nullable', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        foreach (['app_name', 'app_theme', 'format_tanggal'] as $key) {
            if (array_key_exists($key, $data)) {
                $this->settings->set($key, $data[$key], null);
            }
        }

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('app', 'public');
            $this->settings->set('app_logo', $path, null);
        }

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan.');
    }

    protected function currentInstansi(): ?Instansi
    {
        if ($this->tenant->check()) {
            return Instansi::find($this->tenant->id());
        }

        return auth()->user()->instansi;
    }
}
