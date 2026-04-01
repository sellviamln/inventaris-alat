@extends('layouts.app')

@section('title', 'Pengembalian Alat')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Pengembalian Alat</h3>
        <p class="text-muted">Kembalikan alat yang sedang dipinjam</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Pengembalian</h4>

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
                                <th>Aksi</th>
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

                                <!-- AKSI -->
                                <td class="text-center">

                                    <button class="btn btn-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalKembali{{ $item->id }}">
                                        <i class="ti-back-left"></i> Kembalikan
                                    </button>

                                </td>
                            </tr>

                            <!-- MODAL -->
                            <div class="modal fade" id="modalKembali{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="{{ route('peminjam.pengembalian.kembalikan', $item->id) }}" method="POST">
                                            @csrf

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Konfirmasi Pengembalian
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                Apakah Anda yakin ingin mengembalikan alat:
                                                <br>
                                                <strong>{{ $item->alat->nama_alat }}</strong> ?
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success">
                                                    Ya, Kembalikan
                                                </button>
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada alat yang bisa dikembalikan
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