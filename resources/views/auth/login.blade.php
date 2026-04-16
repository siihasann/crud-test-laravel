@extends('layouts.app')
@section('title', 'Login - Katalog Produk')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%)">
    <div class="card p-0" style="width: 420px; border-radius: 16px; overflow: hidden;">
        <div class="p-4 text-white text-center"
             style="background: linear-gradient(135deg, #0f3460, #16213e)">
            <i class="bi bi-box-seam fs-1"></i>
            <h4 class="mt-2 mb-0 fw-bold">Product Catalog</h4>
            <p class="mb-0 opacity-75 small">Masuk ke akun Anda</p>
        </div>
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>

            <hr class="my-3">
            <p class="text-center small mb-0">
                Belum punya akun?
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
