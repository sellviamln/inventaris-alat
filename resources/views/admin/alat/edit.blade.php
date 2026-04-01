@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')

<h1 class="mt-4">Edit Alat</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.alat.index') }}">Alat</a>
    </li>
    <li class="breadcrumb-item active">Edit</li>
</ol>

<div class="card mb-4">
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

        <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama Alat --}}
            <div class="mb-3">
                <label>Nama Alat</label>
                <input type="text"
                    name="nama_alat"
                    class="form-control"
                    value="{{ old('nama_alat', $alat->nama_alat) }}">
            </div>

            {{-- Kategori (Tidak Bisa Diedit) --}}
            <div class="mb-3">
                <label>Kategori</label>
                <input type="text"
                    class="form-control"
                    value="{{ $alat->kategori->nama_kategori ?? '-' }}"
                    disabled>
            </div>

            {{-- Stock --}}
            <div class="mb-3">
                <label>Stok</label>
                <input type="number"
                    name="stock"
                    class="form-control"
                    min="0"
                    value="{{ old('stock', $alat->stock) }}">
            </div>

            {{-- Kondisi --}}
            <div class="mb-3">
                <label>Kondisi</label>
                <select name="kondisi" class="form-select">
                    <option value="baik"
                        {{ old('kondisi', $alat->kondisi) == 'baik' ? 'selected' : '' }}>
                        Baik
                    </option>
                    <option value="rusak"
                        {{ old('kondisi', $alat->kondisi) == 'rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>
                </select>

            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia"
                        {{ old('status', $alat->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="dipinjam"
                        {{ old('status', $alat->status) == 'dipinjam' ? 'selected' : '' }}>
                        Dipinjam
                    </option>
                </select>

            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.alat.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit"
                    class="btn btn-primary">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>

@endsection