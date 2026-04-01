@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Laporan Peminjaman</h3>
        <p class="text-muted">Data peminjaman & pengembalian</p>
    </div>

    <!-- FORM CETAK -->
    <div class="col-md-6 text-end">
        <form action="{{ route('petugas.laporan.cetak') }}" 
              method="GET" 
              class="d-inline-flex gap-2">

            <input type="date" name="tanggal_awal" 
                   class="form-control form-control-sm" required>

            <input type="date" name="tanggal_akhir" 
                   class="form-control form-control-sm" required>

            <button class="btn btn-danger btn-sm">
                <i class="ti-printer"></i> Cetak
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Laporan</h4>

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Nama Alat</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($peminjaman as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td>{{ $item->user->name }}</td>

                                <td>{{ $item->alat->nama_alat }}</td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                                </td>

                                <!-- STATUS -->
                                <td class="text-center">
                                    <label class="badge
                                        @if($item->status == 'menunggu') badge-warning
                                        @elseif($item->status == 'disetujui') badge-success
                                        @elseif($item->status == 'ditolak') badge-danger
                                        @elseif($item->status == 'dikembalikan') badge-info
                                        @endif">
                                        {{ ucfirst($item->status) }}
                                    </label>
                                </td>

                                <!-- DENDA -->
                                <td class="text-center">
                                    @if($item->pengembalian)
                                        Rp{{ number_format($item->pengembalian->denda ?? 0, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data laporan belum tersedia
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection