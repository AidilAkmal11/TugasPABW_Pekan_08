<?php

namespace Modules\Buku\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh menambah dan mengubah buku (lapisan pengaman kedua
     * setelah middleware role:admin pada route).
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'between:1900,'.now()->year],
            'stok' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tahun_terbit.between' => 'Tahun terbit harus antara 1900 sampai '.now()->year.'.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul buku',
            'penulis' => 'penulis',
            'penerbit' => 'penerbit',
            'tahun_terbit' => 'tahun terbit',
            'stok' => 'stok',
        ];
    }
}
