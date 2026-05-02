@extends('layouts.master')
@section('title', 'Surat Ijin Jalan')
@section('page_title', 'Surat Ijin Jalan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Daftar Surat Ijin Jalan</h5>
  @if(auth()->user()->role === 'admin')
  <a href="{{ route('sij.create') }}" class="btn btn-sm btn-white text-primary mb-0">+ Tambah SIJ</a>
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
            <th>NRP</th>
            <th>Jabatan</th>
            <th>Berangkat</th>
            <th>Kembali</th>
            <th>Tujuan</th>
            <th>Status</th>
            <th class="text-end pe-4" style="width: 1%; white-space: nowrap;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($sij as $s)
          <tr>
            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
            <td class="font-weight-bold">{{ $s->nama }}</td>
            <td>{{ $s->nrp }}</td>
            <td>{{ $s->jabatan ?? '—' }}</td>
            <td>{{ $s->tanggal_berangkat?->format('d/m/Y') }}</td>
            <td>{{ $s->tanggal_kembali?->format('d/m/Y') }}</td>
            <td>{{ $s->tujuan }}</td>
            <td>
              @if($s->status === 'disetujui')
              <span class="badge bg-gradient-success">Disetujui</span>
              @elseif($s->status === 'ditolak')
              <span class="badge bg-gradient-danger">Ditolak</span>
              @else
              <span class="badge bg-gradient-warning text-dark">Menunggu</span>
              @endif
            </td>
            <td class="text-end pe-4 align-middle">
              @if(auth()->user()->role === 'admin')
              <div class="table-actions-toolbar ms-auto">
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-1 px-2 mb-0" type="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                    Verifikasi
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow-sm border py-1" style="min-width: 10rem;">
                    @if($s->status !== 'disetujui')
                    <li>
                      <form action="{{ route('sij.status', $s->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="status" value="disetujui">
                        <button type="submit" class="dropdown-item text-success">Setujui</button>
                      </form>
                    </li>
                    @endif
                    @if($s->status !== 'ditolak')
                    <li>
                      <form action="{{ route('sij.status', $s->id) }}" method="post" data-swal-confirm="Tolak pengajuan ini?">
                        @csrf
                        <input type="hidden" name="status" value="ditolak">
                        <button type="submit" class="dropdown-item text-danger">Tolak</button>
                      </form>
                    </li>
                    @endif
                    @if($s->status !== 'menunggu')
                    <li>
                      <form action="{{ route('sij.status', $s->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="status" value="menunggu">
                        <button type="submit" class="dropdown-item">Kembalikan ke menunggu</button>
                      </form>
                    </li>
                    @endif
                  </ul>
                </div>
                <a href="{{ route('sij.edit', $s->id) }}" class="btn btn-sm btn-outline-warning mb-0">Edit</a>
                <a href="{{ route('sij.destroy', $s->id) }}" class="btn btn-sm btn-outline-danger mb-0"
                  data-swal-confirm="Yakin hapus data {{ $s->nama }}?">Hapus</a>
                @if($s->isDisetujui())
                <a href="{{ route('sij.cetak', $s->id) }}" class="btn btn-sm btn-primary mb-0" target="_blank" rel="noopener">Cetak</a>
                @else
                <button type="button" class="btn btn-sm btn-secondary mb-0" disabled title="Hanya jika disetujui">Cetak</button>
                @endif
              </div>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted py-4">Data belum ada</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
