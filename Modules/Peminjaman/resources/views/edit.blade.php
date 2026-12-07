@extends('layouts.app')
@section('title', 'Edit Peminjaman')

@section('content')
    <div class="card shadow-sm" style="max-width: 760px">
        <div class="card-header bg-white fw-semibold">
            <i class="bi bi-pencil-square me-1"></i>Edit Peminjaman
        </div>
        <div class="card-body">
            <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('peminjaman::_form', ['peminjaman' => $peminjaman])
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
