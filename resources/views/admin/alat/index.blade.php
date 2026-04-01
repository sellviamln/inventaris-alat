@extends('layouts.app')

@section('title', 'Data Alat')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Data Alat</h3>
        <p class="text-muted">Manajemen data alat</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-primary btn-sm">
            <i class="ti-plus"></i> Tambah Alat
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar Alat</h4>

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
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Stock</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($alat as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_alat }}</td>
                                <td>{{ $item->kategori->nama_kategori }}</td>
                                <td class="text-center">{{ $item->stock }}</td>

                                <!-- KONDISI -->
                                <td class="text-center">
                                    <label class="badge badge-info">
                                        {{ $item->kondisi }}
                                    </label>
                                </td>

                                <!-- STATUS -->
                                <td class="text-center">
                                    <label class="badge 
                                        {{ $item->status == 'Tersedia' ? 'badge-success' : 'badge-danger' }}">
                                        {{ $item->status }}
                                    </label>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <a href="{{ route('admin.alat.edit',$item->id) }}"
                                       class="btn btn-inverse-warning btn-sm me-1">
                                        <i class="ti-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.alat.destroy',$item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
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
                                <td colspan="7" class="text-center text-muted">
                                    Data alat belum tersedia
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