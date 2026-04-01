@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Dashboard Petugas</h3>
        <p class="text-muted">Monitoring data peminjaman & pengembalian</p>
    </div>
</div>

<div class="row">

    <!-- MENUNGGU -->
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-warning text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Peminjaman Menunggu</h5>
                    <h2 class="mb-0">{{ $menunggu }}</h2>
                    <small>Perlu Persetujuan</small>
                </div>
                <i class="ti-time icon-lg"></i>
            </div>
        </div>
    </div>

    <!-- DISETUJUI -->
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Peminjaman Disetujui</h5>
                    <h2 class="mb-0">{{ $disetujui }}</h2>
                    <small>Sedang Dipinjam</small>
                </div>
                <i class="ti-check-box icon-lg"></i>
            </div>
        </div>
    </div>

    <!-- PENGEMBALIAN -->
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-danger text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Total Pengembalian</h5>
                    <h2 class="mb-0">{{ $totalPengembalian }}</h2>
                    <small>Data Pengembalian</small>
                </div>
                <i class="ti-back-left icon-lg"></i>
            </div>
        </div>
    </div>

</div>

@endsection