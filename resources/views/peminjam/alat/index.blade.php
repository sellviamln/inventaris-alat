@extends('layouts.app')

@section('title', 'Daftar Alat')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Daftar Alat</h3>
        <p class="text-muted">Pilih alat yang ingin dipinjam</p>
    </div>
</div>

<div class="row">

@forelse($alat as $item)

@php
    $stokTersedia = $item->stock - $item->sedang_dipinjam;
@endphp

<div class="col-md-4 grid-margin stretch-card">
    <div class="card shadow-sm border-0">

        <div class="card-body d-flex flex-column">

            <!-- Nama Alat -->
            <h5 class="fw-bold text-primary mb-2">
                {{ $item->nama_alat }}
            </h5>

            <!-- Info -->
            <p class="text-muted mb-2">
                Kategori: {{ $item->kategori->nama_kategori ?? '-' }}
            </p>

            <!-- Badge -->
            <div class="mb-3">
                <label class="badge badge-info">
                    Stok: {{ $stokTersedia }}
                </label>

                @if($stokTersedia > 0)
                    <label class="badge badge-success">
                        Tersedia
                    </label>
                @else
                    <label class="badge badge-danger">
                        Habis
                    </label>
                @endif
            </div>

            <!-- Tombol -->
            <div class="mt-auto">
                @if($stokTersedia > 0)
                    <button type="button"
                        class="btn btn-success w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPinjam{{ $item->id }}">
                        <i class="ti-write"></i> Ajukan
                    </button>
                @else
                    <button class="btn btn-secondary w-100" disabled>
                        Tidak Tersedia
                    </button>
                @endif
            </div>

        </div>

    </div>
</div>

<!-- MODAL PINJAM (FIX BOOTSTRAP 5) -->
<div class="modal fade" id="modalPinjam{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
                @csrf

                <input type="hidden" name="alat_id" value="{{ $item->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Ajukan Peminjaman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <strong>Alat:</strong> {{ $item->nama_alat }}
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date"
                               class="form-control"
                               name="tanggal_pinjam"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date"
                               class="form-control"
                               name="tanggal_kembali"
                               required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        Ajukan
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
<div class="col-12">
    <div class="alert alert-info text-center">
        Tidak ada alat tersedia
    </div>
</div>
@endforelse

</div>

@endsection