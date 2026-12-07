@php
    $item = $peminjaman ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
        <input type="text" id="nama_peminjam" name="nama_peminjam"
               value="{{ old('nama_peminjam', $item?->nama_peminjam) }}"
               class="form-control @error('nama_peminjam') is-invalid @enderror" required>
        @error('nama_peminjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="judul_buku" class="form-label">Judul Buku</label>
        <input type="text" id="judul_buku" name="judul_buku" list="daftar-buku"
               value="{{ old('judul_buku', $item?->judul_buku) }}"
               class="form-control @error('judul_buku') is-invalid @enderror" required>
        <datalist id="daftar-buku">
            @foreach ($buku as $book)
                <option value="{{ $book->judul }}"></option>
            @endforeach
        </datalist>
        @error('judul_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
               value="{{ old('tanggal_pinjam', $item?->tanggal_pinjam?->format('Y-m-d')) }}"
               class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
        @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
        <input type="date" id="tanggal_kembali" name="tanggal_kembali"
               value="{{ old('tanggal_kembali', $item?->tanggal_kembali?->format('Y-m-d')) }}"
               class="form-control @error('tanggal_kembali') is-invalid @enderror" required>
        @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\Modules\Peminjaman\Models\Peminjaman::STATUS as $status)
                <option value="{{ $status }}" @selected(old('status', $item?->status ?? 'Dipinjam') === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="bukti" class="form-label">Bukti Peminjaman</label>
        <input type="file" id="bukti" name="bukti"
               accept=".jpg,.jpeg,.png,.pdf"
               class="form-control @error('bukti') is-invalid @enderror"
               @if (!$item) required @endif>
        @error('bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror>
        @if ($item?->bukti_url)
            <div class="form-text">
                Berkas lama:
                <a href="{{ $item->bukti_url }}" target="_blank" rel="noopener">{{ $item->nama_bukti }}</a>
            </div>
        @endif
    </div>
</div>
