@extends('layouts.app')
@section('title', 'Daftar Buku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Daftar Buku</h4>
            <div class="text-muted small">Kelola koleksi buku perpustakaan</div>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('buku.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Buku
            </a>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('buku.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="search" name="search" value="{{ $search }}"
                           class="form-control" placeholder="Cari judul, penulis, atau penerbit">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            @if (auth()->user()->isAdmin())
                                <th class="text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                            <tr>
                                <td>{{ $buku->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->judul }}</td>
                                <td>{{ $item->penulis }}</td>
                                <td>{{ $item->penerbit }}</td>
                                <td>{{ $item->tahun_terbit }}</td>
                                <td>
                                    <span class="badge {{ $item->stok > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="text-end">
                                        <a href="{{ route('buku.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('buku.destroy', $item) }}" method="POST"
                                              class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-muted py-4">
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $buku->links() }}</div>
        </div>
    </div>
@endsection
