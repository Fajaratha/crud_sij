@extends('layouts.master')
@section('title', 'Edit Prajurit')
@section('page_title', 'Edit Prajurit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Edit Prajurit</h5>
  <a href="{{ route('prajurit.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('prajurit.update', $prajurit->id) }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $prajurit->nama) }}" required>
        @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Pangkat</label>
        <input type="text" class="form-control @error('pangkat') is-invalid @enderror" name="pangkat" value="{{ old('pangkat', $prajurit->pangkat) }}" required>
        @error('pangkat')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label class="form-label">NRP</label>
        <input type="number" class="form-control @error('nrp') is-invalid @enderror" name="nrp" value="{{ old('nrp', $prajurit->nrp) }}" required>
        @error('nrp')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Jabatan</label>
        <input type="text" class="form-control @error('jabatan') is-invalid @enderror" name="jabatan" value="{{ old('jabatan', $prajurit->jabatan) }}" required>
        @error('jabatan')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" class="form-control @error('satuan') is-invalid @enderror" name="satuan" value="{{ old('satuan', $prajurit->satuan) }}" required>
        @error('satuan')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('prajurit.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-warning mb-0">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
