@extends('layouts.master')
@section('title', 'Tambah Admin')
@section('page_title', 'Tambah Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Tambah Admin</h5>
  <a href="{{ route('admin.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('admin.store') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Pangkat</label>
          <input type="text" name="pangkat" class="form-control" value="{{ old('pangkat') }}">
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-primary mb-0">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
