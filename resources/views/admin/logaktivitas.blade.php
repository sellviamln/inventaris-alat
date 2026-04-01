@extends('layouts.app')

@section('title', 'Data Log Aktivitas')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="font-weight-bold">Log Aktivitas</h3>
        <p class="text-muted">Riwayat aktivitas user</p>
    </div>

    <div class="col-md-6 text-end">
        <form action="{{ route('admin.log.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus semua log?')">
                <i class="ti-trash"></i> Hapus Semua
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Log Aktivitas</h4>

                {{-- ALERT --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>User</th>
                                <th>Aktivitas</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($logs as $index => $log)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>

                                <td>{{ $log->user->name ?? '-' }}</td>

                                <td>{{ $log->aktivitas }}</td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($log->waktu)->format('d-m-Y H:i') }}
                                </td>

                                <td class="text-center">

                                    <form action="{{ route('admin.log.destroy', $log->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus log ini?')">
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
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada data log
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