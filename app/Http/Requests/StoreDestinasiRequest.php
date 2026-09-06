<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', 'unique:destinasi_wisata'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'min:20'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gt:budget_min'],
            'musim_terbaik' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.unique' => 'Nama destinasi sudah terdaftar',
            'budget_max.gt' => 'Budget maksimal harus lebih besar dari budget minimal',
        ];
    }
}
