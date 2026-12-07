@extends('layouts.app')
@section('title', 'Tambah User')

@section('content')
    <div class="card shadow-sm" style="max-width: 760px">
        <div class="card-header bg-white fw-semibold"><i class="bi bi-person-plus me-1"></i>Tambah User</div>
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST" novalidate>
                @csrf
                @include('usermanagement::_form')
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
