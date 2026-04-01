@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')

<h1 class="mt-4">Edit Peminjaman</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.peminjaman.index') }}">Peminjaman</a>
    </li>
    <li class="breadcrumb-item active">Edit</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-edit me-1"></i>
        Form Edit Peminjaman
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Pilih Peminjam -->
            <div class="mb-3">
                <label class="form-label">Pilih Peminjam</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Pilih Peminjam --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            {{ $peminjaman->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pilih Alat -->
            <div class="mb-3">
                <label class="form-label">Pilih Alat</label>
                <select name="alat_id" class="form-control" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach ($alat as $item)
                        <option value="{{ $item->id }}"
                            {{ $peminjaman->alat_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_alat }} (Stock: {{ $item->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal Pinjam -->
            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" 
                       name="tanggal_pinjam" 
                       class="form-control"
                       value="{{ $peminjaman->tanggal_pinjam }}"
                       required>
            </div>

            <!-- Tanggal Kembali -->
            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" 
                       name="tanggal_kembali" 
                       class="form-control"
                       value="{{ $peminjaman->tanggal_kembali }}"
                       required>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="menunggu" 
                        {{ $peminjaman->status == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="disetujui" 
                        {{ $peminjaman->status == 'disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="ditolak" 
                        {{ $peminjaman->status == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>

                    <option value="dikembalikan" 
                        {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>
                        Dikembalikan
                    </option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.peminjaman.index') }}" 
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>

@endsection