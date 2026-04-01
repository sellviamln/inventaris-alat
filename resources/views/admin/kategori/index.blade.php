@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Data Kategori</h3>
        <p class="text-muted">Manajemen kategori alat</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
            <i class="ti-plus"></i> Tambah Kategori
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Kategori</h4>

                {{-- Alert --}}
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
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kategori as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td>{{ $item->keterangan }}</td>

                                    <td class="text-center">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                           class="btn btn-inverse-warning btn-sm me-1">
                                            <i class="ti-pencil"></i>
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-inverse-danger btn-sm">
                                                <i class="ti-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Data kategori belum tersedia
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