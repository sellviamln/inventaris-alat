@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

<h1 class="mt-4">Tambah Peminjaman</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.peminjaman.index') }}">Peminjaman</a>
    </li>
    <li class="breadcrumb-item active">Tambah</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Tambah Peminjaman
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

        

        <form action="{{ route('admin.peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Peminjam</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Pilih Peminjam --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Alat</label>
                <select name="alat_id" class="form-control" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach ($alat as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama_alat }} (Stock: {{ $item->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" 
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" 
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="disetujui">Disetujui</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.peminjaman.index') }}" 
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection