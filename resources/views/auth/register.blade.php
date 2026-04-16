@extends('layouts.app')
@section('title', 'Daftar - Katalog Produk')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%)">
    <div class="card p-0" style="width: 440px; border-radius: 16px; overflow: hidden;">
        <div class="p-4 text-white text-center"
             style="background: linear-gradient(135deg, #0f3460, #16213e)">
            <i class="bi bi-person-plus fs-1"></i>
            <h4 class="mt-2 mb-0 fw-bold">Buat Akun</h4>
            <p class="mb-0 opacity-75 small">Daftarkan diri Anda</p>
        </div>
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="John Doe" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="email@contoh.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-person-check me-1"></i>Daftar
                </button>
            </form>

            <hr class="my-3">
            <p class="text-center small mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
