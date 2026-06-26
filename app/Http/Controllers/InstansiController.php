<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstansiRequest;
use App\Models\Instansi;
use App\Services\InstansiProvisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstansiController extends Controller
{
    public function __construct(protected InstansiProvisioner $provisioner) {}

    public function index(Request $request)
    {
        $instansi = Instansi::withCount('users')
            ->when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('instansi.index', compact('instansi'));
    }

    public function create()
    {
        return view('instansi.create');
    }

    public function store(InstansiRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }
        $data['is_active'] = $request->boolean('is_active', true);

        $instansi = Instansi::create($data);
        $this->provisioner->provision($instansi);

        return redirect()->route('instansi.index')->with('success', 'Instansi berhasil dibuat beserta role & kategori default.');
    }

    public function show(Instansi $instansi)
    {
        $instansi->loadCount(['users', 'units', 'kategoriSurats', 'suratMasuks', 'suratKeluars']);

        return view('instansi.show', compact('instansi'));
    }

    public function edit(Instansi $instansi)
    {
        return view('instansi.edit', compact('instansi'));
    }

    public function update(InstansiRequest $request, Instansi $instansi)
    {
        $data = $request->validated();
        if ($request->hasFile('logo')) {
            if ($instansi->logo) {
                Storage::disk('public')->delete($instansi->logo);
            }
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }
        $data['is_active'] = $request->boolean('is_active');

        $instansi->update($data);

        return redirect()->route('instansi.index')->with('success', 'Instansi berhasil diperbarui.');
    }

    public function destroy(Instansi $instansi)
    {
        $instansi->delete();

        return redirect()->route('instansi.index')->with('success', 'Instansi berhasil dihapus.');
    }

    public function switch(Request $request)
    {
        $id = $request->input('instansi_id');
        if ($id) {
            session(['active_instansi_id' => (int) $id]);
        } else {
            session()->forget('active_instansi_id');
        }

        return back()->with('success', 'Konteks instansi diubah.');
    }
}
