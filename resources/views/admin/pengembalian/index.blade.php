@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')

<!-- HEADER -->
<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Data Pengembalian</h3>
        <p class="text-muted">Manajemen data pengembalian alat</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.pengembalian.create', $pengembalian->first()?->peminjaman->id ?? 1) }}" 
           class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Pengembalian
        </a>
    </div>
</div>

<!-- CARD -->
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Pengembalian</h4>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Nama Alat</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                                <th>Aksi</th>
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
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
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

                            <!-- AKSI -->
                            <td class="text-center">

                                <!-- DETAIL -->
                                <button class="btn btn-inverse-info btn-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $item->id }}">
                                    <i class="fa fa-eye"></i>
                                </button>

                                <!-- DELETE -->
                                <form action="{{ route('admin.pengembalian.destroy',$item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-inverse-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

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


<!-- ================= MODAL ================= -->
@foreach ($pengembalian as $item)

<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title">Detail Pengembalian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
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
                        <th>Tanggal Kembali</th>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kondisi Saat Kembali</th>
                        <td>{{ $item->kondisi_kembali }}</td>
                    </tr>

                    @php
                        $hariTerlambat = 0;

                        if ($item->peminjaman?->tanggal_kembali && $item->tanggal_kembali) {
                            $jt = \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali);
                            $tk = \Carbon\Carbon::parse($item->tanggal_kembali);

                            if ($tk->gt($jt)) {
                                $hariTerlambat = $jt->diffInDays($tk);
                            }
                        }
                    @endphp

                    <tr>
                        <th>Hari Terlambat</th>
                        <td>
                            @if($hariTerlambat > 0)
                                <span class="text-danger fw-bold">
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

            <!-- FOOTER -->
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