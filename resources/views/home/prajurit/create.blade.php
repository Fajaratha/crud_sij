@extends('layouts.master')
@section('title', 'Tambah Prajurit')
@section('page_title', 'Tambah Prajurit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Tambah Prajurit</h5>
  <a href="{{ route('prajurit.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('prajurit.store') }}" method="post">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" required>
          @error('nama')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">NRP</label>
          <input type="number" class="form-control @error('nrp') is-invalid @enderror" name="nrp" value="{{ old('nrp') }}" required>
          @error('nrp')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Pangkat</label>
          <input type="text" class="form-control @error('pangkat') is-invalid @enderror" name="pangkat" value="{{ old('pangkat') }}" required>
          @error('pangkat')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" class="form-control @error('jabatan') is-invalid @enderror" name="jabatan" value="{{ old('jabatan') }}" required>
          @error('jabatan')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" class="form-control @error('satuan') is-invalid @enderror" name="satuan" value="{{ old('satuan') }}" required>
        @error('satuan')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('prajurit.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-primary mb-0">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
