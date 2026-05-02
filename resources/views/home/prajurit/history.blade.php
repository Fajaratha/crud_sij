@extends('layouts.master')
@section('title', 'Riwayat Pengajuan SIJ')
@section('page_title', 'Riwayat Pengajuan SIJ')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h5 class="mb-0 text-white">Riwayat Surat Ijin Jalan</h5>
  <a href="{{ route('prajurit.ajukan') }}" class="btn btn-sm btn-white text-primary mb-0">+ Ajukan Baru</a>
</div>

<div class="card">
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead>
          <tr>
            <th class="ps-4" style="width: 3rem;">No</th>
            <th>Tgl pengajuan</th>
            <th>Nomor SIJ</th>
            <th>Jabatan</th>
            <th>Tujuan</th>
            <th>Keperluan</th>
            <th>Berangkat</th>
            <th>Kembali</th>
            <th class="pe-4">Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pengajuan as $p)
          <tr>
            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
            <td class="text-sm">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
            <td class="font-weight-bold text-sm">{{ $p->nomor_sij ?? '—' }}</td>
            <td class="text-sm">{{ $p->jabatan ?? '—' }}</td>
            <td>{{ $p->tujuan }}</td>
            <td>{{ \Illuminate\Support\Str::limit($p->keperluan, 40) }}</td>
            <td>{{ $p->tanggal_berangkat?->format('d/m/Y') }}</td>
            <td>{{ $p->tanggal_kembali?->format('d/m/Y') }}</td>
            <td class="pe-4">
              @if($p->status === 'disetujui')
              <span class="badge bg-gradient-success">Disetujui</span>
              @elseif($p->status === 'ditolak')
              <span class="badge bg-gradient-danger">Ditolak</span>
              @else
              <span class="badge bg-gradient-warning text-dark">Menunggu</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted py-4">Belum ada pengajuan. Ajukan surat dari menu &quot;Ajukan Surat&quot;.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
