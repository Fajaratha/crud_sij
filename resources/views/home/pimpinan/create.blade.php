@extends('layouts.master')
@section('title', 'Tambah Pimpinan')
@section('page_title', 'Tambah Pimpinan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Tambah Pimpinan</h5>
  <a href="{{ route('pimpinan.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('pimpinan.store') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Pangkat</label>
          <input type="text" name="pangkat" class="form-control" value="{{ old('pangkat') }}">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required>
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('pimpinan.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-primary mb-0">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
