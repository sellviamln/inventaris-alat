@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Riwayat Peminjaman</h3>
        <p class="text-muted">Daftar semua peminjaman yang pernah dilakukan</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Peminjaman</h4>

                {{-- ALERT --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Alat</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($peminjaman as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td>{{ $item->alat->nama_alat }}</td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                                </td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                                </td>

                                <!-- STATUS -->
                                <td class="text-center">
                                    <label class="badge 
                                        @if($item->status == 'menunggu') badge-warning
                                        @elseif($item->status == 'disetujui') badge-success
                                        @elseif($item->status == 'ditolak') badge-danger
                                        @elseif($item->status == 'selesai') badge-info
                                        @endif">
                                        {{ ucfirst($item->status) }}
                                    </label>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada peminjaman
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