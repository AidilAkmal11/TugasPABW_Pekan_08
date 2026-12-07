@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Data Peminjaman</h4>
            <div class="text-muted small">Kelola transaksi peminjaman buku</div>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Peminjaman
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="search" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama peminjam, judul, atau status">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i>Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Bukti</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            <tr>
                                <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama_peminjam }}</td>
                                <td>{{ $item->judul_buku }}</td>
                                <td>{{ $item->tanggal_pinjam->format('d-m-Y') }}</td>
                                <td>{{ $item->tanggal_kembali->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge {{ $item->status === 'Dipinjam' ? 'text-bg-warning' : 'text-bg-success' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->bukti_url)
                                        <a href="{{ $item->bukti_url }}" target="_blank" rel="noopener">
                                            {{ $item->nama_bukti ?: 'Lihat bukti' }}
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('peminjaman.destroy', $item) }}" method="POST"
                                          class="d-inline" onsubmit="return confirm('Hapus data peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $peminjaman->links() }}</div>
        </div>
    </div>
@endsection
