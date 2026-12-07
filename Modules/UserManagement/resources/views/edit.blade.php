@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
    <div class="card shadow-sm" style="max-width: 760px">
        <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square me-1"></i>Edit User</div>
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('usermanagement::_form', ['user' => $user])
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
