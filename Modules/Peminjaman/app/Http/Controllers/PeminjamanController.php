<?php

namespace Modules\Peminjaman\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\Peminjaman\Http\Requests\PeminjamanRequest;
use Modules\Peminjaman\Models\Peminjaman;
use Modules\Buku\Models\Buku;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan halaman. Data dimuat melalui AJAX.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $peminjaman = Peminjaman::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_peminjam', 'like', "%{$search}%")
                        ->orWhere('judul_buku', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman::index', [
            'peminjaman' => $peminjaman,
            'search' => $search,
        ]);
    }

    /**
     * Kembalikan seluruh data peminjaman dalam bentuk JSON.
     */
    public function getData(): JsonResponse
    {
        return response()->json(Peminjaman::latest('id')->get());
    }

    public function create(): View
    {
        return view('peminjaman::create', [
            'buku' => Buku::where('stok', '>', 0)->orderBy('judul')->get(),
        ]);
    }

    /**
     * Simpan peminjaman baru beserta berkas buktinya.
     */
    public function store(PeminjamanRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->safe()->except('bukti');
        $file = $request->file('bukti');

        if ($file) {
            $data['bukti'] = $file->store('bukti_peminjaman', 'public');
            $data['nama_bukti'] = $file->getClientOriginalName();
        }

        Peminjaman::create($data);

        if (! $request->expectsJson()) {
            return redirect()->route('peminjaman.index')
                ->with('success', 'Data peminjaman berhasil disimpan.');
        }

        return response()->json(['success' => 'Data peminjaman berhasil disimpan.']);
    }

    /**
     * Kembalikan satu data untuk mengisi form edit.
     */
    public function edit(Peminjaman $peminjaman): View|JsonResponse
    {
        if (request()->expectsJson()) {
            return response()->json($peminjaman);
        }

        return view('peminjaman::edit', [
            'peminjaman' => $peminjaman,
            'buku' => Buku::orderBy('judul')->get(),
        ]);
    }

    /**
     * Tampilan edit lama yang dipakai pemanggil AJAX.
     */
    public function show(Peminjaman $peminjaman): JsonResponse
    {
        return response()->json($peminjaman);
    }

    /**
     * Perbarui data. Berkas lama diganti hanya jika ada berkas baru.
     */
    public function update(PeminjamanRequest $request, Peminjaman $peminjaman): JsonResponse|RedirectResponse
    {
        $data = $request->safe()->except('bukti');

        if ($request->hasFile('bukti')) {
            if ($peminjaman->bukti) {
                Storage::disk('public')->delete($peminjaman->bukti);
            }

            $file = $request->file('bukti');
            $data['bukti'] = $file->store('bukti_peminjaman', 'public');
            $data['nama_bukti'] = $file->getClientOriginalName();
        }

        $peminjaman->update($data);

        if (! $request->expectsJson()) {
            return redirect()->route('peminjaman.index')
                ->with('success', 'Data peminjaman berhasil diperbarui.');
        }

        return response()->json(['success' => 'Data peminjaman berhasil diperbarui.']);
    }

    /**
     * Hapus data beserta berkas buktinya di storage.
     */
    public function destroy(Request $request, Peminjaman $peminjaman): JsonResponse|RedirectResponse
    {
        if ($peminjaman->bukti) {
            Storage::disk('public')->delete($peminjaman->bukti);
        }

        $peminjaman->delete();

        if (! $request->expectsJson()) {
            return redirect()->route('peminjaman.index')
                ->with('success', 'Data peminjaman berhasil dihapus.');
        }

        return response()->json(['success' => 'Data peminjaman berhasil dihapus.']);
    }
}
