@extends('layouts.guest')
@section('title', 'Login')

@section('content')
    <h5 class="mb-3">Masuk ke akun Anda</h5>

    <form action="{{ route('login.store') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100">Login</button>
    </form>

    <p class="text-center mt-3 mb-0 small">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai anggota</a></p>
@endsection
