@extends('layouts.master')
@section('title', 'Edit Admin')
@section('page_title', 'Edit Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Edit Admin</h5>
  <a href="{{ route('admin.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('admin.update', $admin->id) }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Password <span class="text-muted text-xs">(kosongkan jika tidak diubah)</span></label>
          <input type="password" name="password" class="form-control" autocomplete="new-password">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Pangkat</label>
          <input type="text" name="pangkat" class="form-control" value="{{ old('pangkat', $admin->pangkat) }}">
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-warning mb-0">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
