@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - Rumahku Care')

@section('content')
<style>
  /* Pengganti "row ... w-100" (margin negatif row membuat halaman melebar di HP) */
  .auth-wrap {
    width: 100%;
    display: flex;
    justify-content: center;
    padding-left: 1rem;
    padding-right: 1rem;
  }
  .auth-card {
    width: 100%;
    max-width: 420px;
    margin: 0 auto;
  }
  .auth-card .form-control { min-height: 48px; font-size: 16px; }
  .auth-card .btn { min-height: 48px; }
  @media (max-width: 360px) {
    .auth-wrap { padding-left: .75rem; padding-right: .75rem; }
  }
</style>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="glass-panel p-4 p-md-5 shadow-sm">
      <div class="text-center mb-4">
        <div class="brand-symbol avatar-lg mx-auto mb-2">
          <i class="bi bi-key"></i>
        </div>
        <h4 class="fw-bold text-dark mb-1">Lupa Kata Sandi</h4>
        <p class="text-muted small">Masukkan email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>
      </div>

      @if (session('status'))
        <div class="alert alert-info border-0 small mb-4" role="alert">
          <i class="bi bi-info-circle me-1"></i> {{ session('status') }}
        </div>
      @endif

      <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-4">
          <label for="email" class="form-label text-muted small mb-1">Alamat Email</label>
          <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" autocapitalize="none" required autofocus>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-dark w-100 fw-semibold mb-3">
          Kirim Tautan Pemulihan
        </button>

        <div class="text-center">
          <a href="{{ route('login') }}" class="small fw-semibold text-muted text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
