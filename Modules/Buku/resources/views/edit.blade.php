@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
    <div class="card shadow-sm" style="max-width: 760px">
        <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square me-1"></i>Edit Buku</div>
        <div class="card-body">
            <form action="{{ route('buku.update', $buku) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('buku::_form', ['buku' => $buku])
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
