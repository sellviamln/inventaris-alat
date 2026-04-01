@extends('layouts.app')

@section('title', 'Tambah Pengembalian')

@section('content')

<h1 class="mt-4">Tambah Pengembalian</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengembalian.index') }}">Pengembalian</a></li>
    <li class="breadcrumb-item active">Tambah Pengembalian</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-undo-alt me-1"></i> Form Pengembalian
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pengembalian.store') }}" method="POST">
            @csrf

            <!-- User (readonly) -->
            <div class="mb-3">
                <label class="form-label">Nama Peminjam</label>
                <input type="text" class="form-control" value="{{ $peminjaman->user->name }}" readonly>
                <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">
            </div>

            <!-- Alat (readonly) -->
            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" class="form-control" value="{{ $peminjaman->alat->nama_alat }}" readonly>
                <input type="hidden" name="alat_id" value="{{ $peminjaman->alat->id }}">
            </div>

            <!-- Tanggal Pinjam (readonly) -->
            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" class="form-control" 
                       value="{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d') }}" readonly>
            </div>

            <!-- Tanggal Kembali (input user) -->
            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                       name="tanggal_kembali" value="{{ old('tanggal_kembali') }}">
                @error('tanggal_kembali')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kondisi Alat -->
            <div class="mb-3">
                <label class="form-label">Kondisi Alat</label>
                <input type="text" class="form-control @error('kondisi_kembali') is-invalid @enderror"
                       name="kondisi_kembali" value="{{ old('kondisi_kembali') }}">
                @error('kondisi_kembali')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>

@endsection