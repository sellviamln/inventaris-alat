@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Persetujuan Peminjaman</h3>
        <p class="text-muted">Manajemen persetujuan peminjaman alat</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Peminjaman Menunggu</h4>

                {{-- ALERT --}}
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
                                    <label class="badge badge-warning">
                                        {{ ucfirst($item->status) }}
                                    </label>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <!-- SETUJUI -->
                                    <form action="{{ route('petugas.peminjaman.setujui',$item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Setujui peminjaman ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-inverse-success btn-sm me-1">
                                            <i class="ti-check"></i>
                                        </button>
                                    </form>

                                    <!-- TOLAK (OPSIONAL BIAR LEBIH LENGKAP) -->
                                    <form action="{{ route('petugas.peminjaman.tolak',$item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tolak peminjaman ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-inverse-danger btn-sm">
                                            <i class="ti-close"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Tidak ada peminjaman yang perlu disetujui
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