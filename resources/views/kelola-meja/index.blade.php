@extends('layouts.app')

@section('title', 'Kelola Meja - FOODVATION')

@section('content')
<div class="card fv-card">
    <div class="fv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="h5 fw-bold mb-0">Daftar Meja</h1>
            <small class="text-muted">Pantau nomor meja, ruangan terkait, kapasitas, dan status</small>
        </div>
        <a href="{{ route('kelola-mejas.create') }}" class="btn btn-fv btn-sm">+ Tambah Meja</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-fv align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nomor Meja</th>
                        <th>Ruangan</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tables as $table)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $table->nomor_meja }}</td>
                            <td>{{ $table->room->nama_ruangan ?? '-' }}</td>
                            <td>{{ $table->kapasitas }} orang</td>
                            <td>
                                @if ($table->status === 'tersedia')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Tersedia</span>
                                @elseif ($table->status === 'dipesan')
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Dipesan</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Terisi</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('kelola-mejas.destroy', $table->id) }}" method="POST" class="d-inline-flex gap-1" onsubmit="return confirm('Yakin ingin menghapus meja ini?')">
                                    <a href="{{ route('kelola-mejas.edit', $table->id) }}" class="btn btn-outline-warning btn-sm text-dark">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data meja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
