@extends('layouts.master')
@section('title', 'Data Prajurit')
@section('page_title', 'Data Prajurit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Daftar Prajurit</h5>
  @if(auth()->user()->role === 'admin')
  <a href="{{ route('prajurit.create') }}" class="btn btn-sm btn-white text-primary mb-0">+ Tambah Prajurit</a>
  @endif
</div>

<div class="card">
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead>
          <tr>
            <th class="ps-4" style="width: 3rem;">No</th>
            <th>Nama</th>
            <th>Pangkat</th>
            <th>NRP</th>
            <th>Jabatan</th>
            <th>Satuan</th>
            <th class="text-end pe-4" style="width: 1%; white-space: nowrap;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($prajurit as $p)
          <tr>
            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
            <td class="font-weight-bold">{{ $p->nama }}</td>
            <td>{{ $p->pangkat }}</td>
            <td>{{ $p->nrp }}</td>
            <td>{{ $p->jabatan }}</td>
            <td>{{ $p->satuan }}</td>
            <td class="text-end pe-4 align-middle">
              @if(auth()->user()->role === 'admin')
              <div class="table-actions-toolbar ms-auto">
                <a href="{{ route('prajurit.edit', $p->id) }}" class="btn btn-sm btn-outline-warning mb-0">Edit</a>
                <a href="{{ route('prajurit.destroy', $p->id) }}" class="btn btn-sm btn-outline-danger mb-0"
                  data-swal-confirm="Yakin hapus {{ $p->nama }}?">Hapus</a>
              </div>
              @else
              <span class="text-muted">&mdash;</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">Data belum ada</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
