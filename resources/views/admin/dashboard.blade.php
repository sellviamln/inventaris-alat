@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="row">
    <div class="col-md-12 mb-4">
        <h3 class="font-weight-bold">Dashboard Admin</h3>
        <h6 class="font-weight-normal text-muted">
            Selamat datang di sistem peminjaman alat
        </h6>
    </div>
</div>

<div class="row">

    <!-- PETUGAS -->
    <div class="col-md-6 col-lg-3 grid-margin stretch-card">
        <div class="card card-tale">
            <div class="card-body">
                <p class="mb-4">Total Petugas</p>
                <p class="fs-30 mb-2">{{ $totalPetugas }}</p>
                <p>Data petugas aktif</p>
            </div>
        </div>
    </div>

    <!-- KATEGORI -->
    <div class="col-md-6 col-lg-3 grid-margin stretch-card">
        <div class="card card-dark-blue">
            <div class="card-body">
                <p class="mb-4">Total Kategori</p>
                <p class="fs-30 mb-2">{{ $totalKategori }}</p>
                <p>Jumlah kategori alat</p>
            </div>
        </div>
    </div>

    <!-- PEMINJAMAN -->
    <div class="col-md-6 col-lg-3 grid-margin stretch-card">
        <div class="card card-light-blue">
            <div class="card-body">
                <p class="mb-4">Total Peminjaman</p>
                <p class="fs-30 mb-2">{{ $totalPeminjaman }}</p>
                <p>Transaksi peminjaman</p>
            </div>
        </div>
    </div>

    <!-- PENGEMBALIAN -->
    <div class="col-md-6 col-lg-3 grid-margin stretch-card">
        <div class="card card-light-danger">
            <div class="card-body">
                <p class="mb-4">Total Pengembalian</p>
                <p class="fs-30 mb-2">{{ $totalPengembalian }}</p>
                <p>Data pengembalian alat</p>
            </div>
        </div>
    </div>

</div>

@endsection