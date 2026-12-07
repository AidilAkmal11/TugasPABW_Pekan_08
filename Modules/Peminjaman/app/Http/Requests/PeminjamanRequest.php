<?php

namespace Modules\Peminjaman\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Peminjaman\Models\Peminjaman;

class PeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Berkas wajib saat menambah data, dan opsional saat mengubah (berkas lama dipertahankan).
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $peminjaman = $this->route('peminjaman');

        return [
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', Rule::in(Peminjaman::STATUS)],
            'bukti' => [$peminjaman ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
            'status.in' => 'Status harus Dipinjam atau Dikembalikan.',
            'bukti.required' => 'Foto/berkas bukti peminjaman wajib diunggah.',
            'bukti.mimes' => 'Berkas harus berformat jpg, jpeg, png, atau pdf.',
            'bukti.max' => 'Ukuran berkas maksimal 2 MB.',
            'bukti.file' => 'Bukti harus berupa berkas.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_peminjam' => 'nama peminjam',
            'judul_buku' => 'judul buku',
            'tanggal_pinjam' => 'tanggal pinjam',
            'tanggal_kembali' => 'tanggal kembali',
            'status' => 'status',
            'bukti' => 'bukti peminjaman',
        ];
    }
}
