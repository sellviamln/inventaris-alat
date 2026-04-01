@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Data Peminjaman</h3>
        <p class="text-muted">Manajemen data peminjaman alat</p>
    </div>

    <div class="col-md-6 text-end">
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary btn-sm">
            <i class="ti-plus"></i> Tambah Peminjaman
        </a>

        <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-success btn-sm">
            <i class="ti-reload"></i> Pengembalian
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Peminjaman</h4>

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
                                <th>Aksi</th>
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

                                <!-- AKSI -->
                                <td class="text-center">

                                    <a href="{{ route('admin.peminjaman.edit',$item->id) }}"
                                       class="btn btn-inverse-warning btn-sm me-1">
                                        <i class="ti-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.peminjaman.destroy',$item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-inverse-danger btn-sm">
                                            <i class="ti-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data peminjaman belum tersedia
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