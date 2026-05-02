@extends('layouts.master')
@section('title', 'Data Pimpinan')
@section('page_title', 'Data Pimpinan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Data Pimpinan</h5>
  @if (!$pimpinan)
  <a href="{{ route('pimpinan.create') }}" class="btn btn-sm btn-white text-primary mb-0">+ Tambah Pimpinan</a>
  @endif
</div>

<div class="card">
  <div class="card-body px-0 pt-0 pb-2">
    @if ($pimpinan)
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead>
          <tr>
            <th class="ps-4">Nama</th>
            <th>Pangkat</th>
            <th>Jabatan</th>
            <th class="text-end pe-4" style="width: 1%; white-space: nowrap;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="ps-4 font-weight-bold">{{ $pimpinan->nama }}</td>
            <td>{{ $pimpinan->pangkat }}</td>
            <td>{{ $pimpinan->jabatan }}</td>
            <td class="text-end pe-4 align-middle">
              <div class="table-actions-toolbar ms-auto">
                <a href="{{ route('pimpinan.edit', $pimpinan->id) }}" class="btn btn-sm btn-outline-warning mb-0">Edit</a>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    @else
    <p class="text-center text-muted py-4 mb-0">Data pimpinan belum ada</p>
    @endif
  </div>
</div>
@endsection
