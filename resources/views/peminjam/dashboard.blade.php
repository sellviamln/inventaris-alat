@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Dashboard Peminjam</h3>
        <p class="text-muted">Ringkasan aktivitas peminjaman alat</p>
    </div>
</div>

<div class="row">

    <!-- Alat Tersedia -->
    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-primary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1">Alat Tersedia</p>
                    <h3 class="mb-0">{{ $totalAlat }}</h3>
                </div>
                <i class="ti-package menu-icon fs-1"></i>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-info text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1">Total Peminjaman</p>
                    <h3 class="mb-0">{{ $totalPeminjaman }}</h3>
                </div>
                <i class="ti-exchange-vertical fs-1"></i>
            </div>
        </div>
    </div>

    <!-- Menunggu -->
    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-warning text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1">Menunggu</p>
                    <h3 class="mb-0">{{ $menunggu }}</h3>
                </div>
                <i class="ti-time fs-1"></i>
            </div>
        </div>
    </div>

    <!-- Disetujui -->
    <div class="col-md-3 grid-margin stretch-card">
        <div class="card bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1">Disetujui</p>
                    <h3 class="mb-0">{{ $disetujui }}</h3>
                </div>
                <i class="ti-check-box fs-1"></i>
            </div>
        </div>
    </div>

</div>

{{-- MENU CEPAT --}}
<div class="row mt-4">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Menu Cepat</h4>

                <div class="row">

                    <div class="col-md-4">
                        <a href="{{ route('peminjam.alat.index') }}" 
                           class="btn btn-primary w-100 mb-3">
                            <i class="ti-package me-1"></i> Lihat Alat
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a href="{{ route('peminjam.peminjaman.index') }}" 
                           class="btn btn-success w-100 mb-3">
                            <i class="ti-write me-1"></i> Ajukan Peminjaman
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a href="{{ route('peminjam.pengembalian.index') }}" 
                           class="btn btn-danger w-100 mb-3">
                            <i class="ti-back-left me-1"></i> Pengembalian
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection