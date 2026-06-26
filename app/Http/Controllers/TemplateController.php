<?php

namespace App\Http\Controllers;

use App\Models\TemplateSurat;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = TemplateSurat::latest()->paginate(10);

        return view('template.index', compact('templates'));
    }

    public function create()
    {
        return view('template.create');
    }

    public function store(Request $request)
    {
        TemplateSurat::create($this->validateData($request));

        return redirect()->route('template.index')->with('success', 'Template berhasil ditambahkan.');
    }

    public function show(TemplateSurat $template)
    {
        return view('template.show', compact('template'));
    }

    public function edit(TemplateSurat $template)
    {
        return view('template.edit', compact('template'));
    }

    public function update(Request $request, TemplateSurat $template)
    {
        $template->update($this->validateData($request));

        return redirect()->route('template.index')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(TemplateSurat $template)
    {
        $template->delete();

        return redirect()->route('template.index')->with('success', 'Template berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kop' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'penomoran_format' => ['nullable', 'string', 'max:255'],
            'footer' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
