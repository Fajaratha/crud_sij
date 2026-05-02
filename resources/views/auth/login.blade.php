@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<div class="card login-card bg-white">
  <div class="card-body p-4 p-md-5">
    <div class="text-center mb-4">
      <div class="login-brand mx-auto mb-3">
        <i class="ni ni-key-25" aria-hidden="true"></i>
      </div>
      <h4 class="font-weight-bolder mb-1">Surat Ijin Jalan</h4>
      <p class="text-sm text-muted mb-0">Silakan masuk dengan akun Anda</p>
    </div>

    <form method="POST" action="{{ url('/login') }}" novalidate>
      @csrf

      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="nama@email.com" required autocomplete="username">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label class="form-label" for="password">Kata sandi</label>
        <input type="password" name="password" id="password"
          class="form-control @error('password') is-invalid @enderror"
          placeholder="••••••••" required autocomplete="current-password">
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-lg w-100 mb-0">Masuk</button>
    </form>
  </div>
</div>
@endsection
