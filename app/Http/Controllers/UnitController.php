<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::with('parent')->orderBy('level')->orderBy('nama')->paginate(15);

        return view('unit.index', compact('units'));
    }

    public function create()
    {
        $parents = Unit::orderBy('nama')->get();

        return view('unit.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Unit::create($data);

        return redirect()->route('unit.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        $parents = Unit::where('id', '!=', $unit->id)->orderBy('nama')->get();

        return view('unit.edit', compact('unit', 'parents'));
    }

    public function update(Request $request, Unit $unit)
    {
        $unit->update($this->validateData($request));

        return redirect()->route('unit.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('unit.index')->with('success', 'Unit berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['nullable', 'string', 'max:50'],
            'parent_id' => ['nullable', 'integer', 'exists:units,id'],
            'level' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
