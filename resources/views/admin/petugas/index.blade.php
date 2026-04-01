@extends('layouts.app')

@section('title', 'Data User')

@section('content')

<!-- HEADER -->
<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Data User</h3>
        <p class="text-muted">Manajemen data petugas</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Petugas
        </a>
    </div>
</div>

<!-- CARD -->
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Daftar User</h4>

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
                                <th>Nama Petugas</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($petugas as $item)
                            <tr>

                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $item->email }}</td>

                                <!-- ROLE -->
                                <td class="text-center">
                                    <label class="badge badge-info">
                                        {{ ucfirst($item->role) }}
                                    </label>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <!-- EDIT -->
                                    <a href="{{ route('admin.petugas.edit',$item->id) }}"
                                       class="btn btn-inverse-warning btn-sm me-1">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.petugas.destroy',$item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-inverse-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Data petugas belum tersedia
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