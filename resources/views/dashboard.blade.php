@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h4 class="mb-1">Selamat datang, {{ auth()->user()->name }}!</h4>
        <span class="text-muted">
            Anda login sebagai
            <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-danger' : 'text-bg-primary' }}">{{ auth()->user()->role->label() }}</span>
        </span>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <div class="text-muted small">Total Buku</div>
                <div class="fs-2 fw-bold text-primary">{{ $totalBuku }}</div>
                <a href="{{ route('buku.index') }}" class="small">Lihat buku &rarr;</a>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <div class="text-muted small">Sedang Dipinjam</div>
                <div class="fs-2 fw-bold text-warning">{{ $totalDipinjam }}</div>
                <a href="{{ route('peminjaman.index') }}" class="small">Lihat peminjaman &rarr;</a>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <div class="text-muted small">Total Transaksi Peminjaman</div>
                <div class="fs-2 fw-bold text-success">{{ $totalPeminjaman }}</div>
            </div></div>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100"><div class="card-body">
                    <div class="text-muted small">Total User</div>
                    <div class="fs-2 fw-bold text-danger">{{ $totalUsers }}</div>
                    <a href="{{ route('admin.users.index') }}" class="small">Kelola user &rarr;</a>
                </div></div>
            </div>
        @endif
    </div>
@endsection
