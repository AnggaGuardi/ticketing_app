<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTipeTiketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama,' . ($this->route('tipe_tiket')->id ?? 'NULL'),
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tipe tiket wajib diisi.',
            'nama.string' => 'Nama tipe tiket harus berupa teks.',
            'nama.max' => 'Nama tipe tiket maksimal 255 karakter.',
            'nama.unique' => 'Nama tipe tiket sudah ada.',
        ];
    }
}
