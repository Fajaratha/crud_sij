@extends('layouts.master')
@section('title', 'Data Admin')
@section('page_title', 'Data Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Daftar Admin</h5>
  <a href="{{ route('admin.create') }}" class="btn btn-sm btn-white text-primary mb-0">+ Tambah Admin</a>
</div>

<div class="card">
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead>
          <tr>
            <th class="ps-4">Nama</th>
            <th>Pangkat / Peran</th>
            <th class="text-end pe-4" style="width: 1%; white-space: nowrap;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($admin as $a)
          <tr>
            <td class="ps-4 font-weight-bold">{{ $a->name }}</td>
            <td>{{ $a->pangkat ?? ucfirst($a->role) }}</td>
            <td class="text-end pe-4 align-middle">
              <div class="table-actions-toolbar ms-auto">
                <a href="{{ route('admin.edit', $a->id) }}" class="btn btn-sm btn-outline-warning mb-0">Edit</a>
                <a href="{{ route('admin.destroy', $a->id) }}" class="btn btn-sm btn-outline-danger mb-0"
                  data-swal-confirm="Yakin hapus {{ $a->name }}?">Hapus</a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" class="text-center text-muted py-4">Data admin belum ada</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
