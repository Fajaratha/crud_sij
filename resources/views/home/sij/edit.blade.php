@extends('layouts.master')
@section('title', 'Edit SIJ')
@section('page_title', 'Edit Surat Ijin Jalan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Form Edit SIJ</h5>
  <a href="{{ route('sij.index') }}" class="btn btn-sm btn-white text-primary mb-0">Kembali</a>
</div>

<div class="card">
  <div class="card-body p-4">
    <form action="{{ route('sij.update', $sij->id) }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama', $sij->nama) }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">NRP</label>
          <input type="text" name="nrp" class="form-control" value="{{ old('nrp', $sij->nrp) }}" required>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $sij->jabatan) }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Tujuan</label>
          <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $sij->tujuan) }}" required>
        </div>
      </div>
      <div class="row">
        <div class="col-12 mb-3">
          <label class="form-label">Keperluan</label>
          <input type="text" name="keperluan" class="form-control" value="{{ old('keperluan', $sij->keperluan) }}" required>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal Berangkat</label>
          <input type="date" name="tanggal_berangkat" class="form-control" value="{{ old('tanggal_berangkat', $sij->tanggal_berangkat?->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal Kembali</label>
          <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali', $sij->tanggal_kembali?->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Status persetujuan</label>
          <select name="status" class="form-control" required>
            <option value="menunggu" @selected(old('status', $sij->status) === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected(old('status', $sij->status) === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected(old('status', $sij->status) === 'ditolak')>Ditolak</option>
          </select>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ route('sij.index') }}" class="btn btn-outline-secondary mb-0">Batal</a>
        <button type="submit" class="btn btn-warning mb-0">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
