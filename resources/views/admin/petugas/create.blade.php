@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
<section class="section">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Tambah Pengguna</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.petugas.index') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">Nama </label>
                            <input type="text" name="name" class="form-control" id="name">
                            @error('name')
                            <div class="text-danger">{{ $message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email </label>
                            <input type="email" name="email" class="form-control" id="email">
                            @error('email')
                            <div class="text-danger">{{ $message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Password </label>
                            <input type="password" name="password" class="form-control" id="password">
                            @error('password')
                            <div class="text-danger">{{ $message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" class="form-control">
                                <option value="">-- Pilih Role --</option>
                                <option value="petugas">Petugas</option>
                                <option value="peminjam">Peminjam</option>
                            </select>
                            @error('role')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.petugas.index')}}" class="btn btn-secondary">Kembali</a>

                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection