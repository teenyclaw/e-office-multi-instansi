<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'surat_masuk_id' => ['required', 'integer', 'exists:surat_masuks,id'],
            'to_user_id' => ['required', 'integer', 'exists:users,id'],
            'parent_id' => ['nullable', 'integer', 'exists:disposisis,id'],
            'prioritas' => ['required', 'in:rendah,normal,tinggi,urgent'],
            'deadline' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}
