@extends('layouts.app')

@section('title', 'Manajemen Ruangan - FOODVATION')

@section('content')
<div class="card fv-card">
    <div class="fv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="h5 fw-bold mb-0">Daftar Ruangan Restoran</h1>
            <small class="text-muted">Kelola kapasitas dan status ketersediaan ruangan</small>
        </div>
        <a href="{{ route('rooms.create') }}" class="btn btn-fv btn-sm">+ Tambah Ruangan</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-fv align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $room->nama_ruangan }}</td>
                        <td>{{ $room->kapasitas }} Orang</td>
                        <td class="text-muted">{{ $room->deskripsi ?? '-' }}</td>
                        <td>
                            @if ($room->status === 'tersedia')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Tersedia</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Penuh</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline-flex gap-1" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                                <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-outline-warning btn-sm text-dark">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data ruangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
