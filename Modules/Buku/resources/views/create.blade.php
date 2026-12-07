@extends('layouts.app')
@section('title', 'Tambah Buku')

@section('content')
    <div class="card shadow-sm" style="max-width: 760px">
        <div class="card-header bg-white fw-semibold"><i class="bi bi-plus-circle me-1"></i>Tambah Buku</div>
        <div class="card-body">
            <form action="{{ route('buku.store') }}" method="POST" novalidate>
                @csrf
                @include('buku::_form')
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
