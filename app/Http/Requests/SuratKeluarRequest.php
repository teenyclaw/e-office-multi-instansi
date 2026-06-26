<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['nullable', 'integer', 'exists:kategori_surats,id'],
            'template_id' => ['nullable', 'integer', 'exists:template_surats,id'],
            'tujuan' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'status' => ['nullable', 'in:draft,review,ditandatangani,dikirim,arsip'],
            'catatan_revisi' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }
}
