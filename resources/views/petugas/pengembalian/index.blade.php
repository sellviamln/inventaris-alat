@extends('layouts.app')

@section('title', 'Monitoring Pengembalian')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Monitoring Pengembalian</h3>
        <p class="text-muted">Pemantauan status pengembalian alat</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Pengembalian</h4>

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Nama Alat</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Denda</th>
                                <th>Detail</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse ($pengembalian as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>{{ $item->peminjaman?->user?->name ?? '-' }}</td>

                            <td>{{ $item->peminjaman?->alat?->nama_alat ?? '-' }}</td>

                            <td class="text-center">
                                {{ $item->peminjaman?->tanggal_pinjam 
                                    ? \Carbon\Carbon::parse($item->peminjaman->tanggal_pinjam)->format('d-m-Y') 
                                    : '-' }}
                            </td>

                            <td class="text-center">
                                {{ $item->peminjaman?->tanggal_kembali 
                                    ? \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali)->format('d-m-Y') 
                                    : '-' }}
                            </td>

                            <!-- STATUS -->
                            <td class="text-center">
                                <label class="badge 
                                    {{ $item->status == 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($item->status) }}
                                </label>
                            </td>

                            <!-- DENDA -->
                            <td class="text-center">
                                Rp{{ number_format($item->denda ?? 0, 0, ',', '.') }}
                            </td>

                            <!-- DETAIL -->
                            <td class="text-center">
                                <button class="btn btn-inverse-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $item->id }}">
                                    <i class="ti-eye"></i>
                                </button>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Data pengembalian belum tersedia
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


{{-- ================= MODAL DETAIL (FIX) ================= --}}
@foreach ($pengembalian as $item)

<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Pengembalian</h5>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Nama Peminjam</th>
                        <td>{{ $item->peminjaman?->user?->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nama Alat</th>
                        <td>{{ $item->peminjaman?->alat?->nama_alat ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>
                            {{ $item->peminjaman?->tanggal_pinjam 
                                ? \Carbon\Carbon::parse($item->peminjaman->tanggal_pinjam)->format('d-m-Y') 
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jatuh Tempo</th>
                        <td>
                            {{ $item->peminjaman?->tanggal_kembali 
                                ? \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali)->format('d-m-Y') 
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Dikembalikan</th>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kondisi Saat Kembali</th>
                        <td>{{ $item->kondisi_kembali }}</td>
                    </tr>

                    @php
                        $jt = $item->peminjaman?->tanggal_kembali 
                              ? \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali) : null;

                        $tk = $item->tanggal_kembali 
                              ? \Carbon\Carbon::parse($item->tanggal_kembali) : null;

                        $hariTerlambat = ($jt && $tk && $tk->greaterThan($jt)) 
                            ? $jt->diffInDays($tk) : 0;
                    @endphp

                    <tr>
                        <th>Hari Terlambat</th>
                        <td>
                            @if($hariTerlambat > 0)
                                <span class="text-danger font-weight-bold">
                                    {{ $hariTerlambat }} hari
                                </span>
                            @else
                                <span class="text-success">
                                    Tidak terlambat
                                </span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Denda</th>
                        <td>Rp{{ number_format($item->denda ?? 0, 0, ',', '.') }}</td>
                    </tr>

                </table>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endforeach

@endsection