@extends('layouts.app')

@section('title', 'Manajemen Menu - FOODVATION')

@section('content')
<div class="card fv-card">
    <div class="fv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="h5 fw-bold mb-0">Daftar Menu Restoran</h1>
            <small class="text-muted">Atur harga, kategori, dan status ketersediaan menu</small>
        </div>
        <a href="{{ route('menus.create') }}" class="btn btn-fv btn-sm">+ Tambah Menu</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-fv align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    @php
                        $status = strtolower(trim((string) ($menu->status ?? 'tersedia')));
                    @endphp
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                        <td>{{ $menu->kategori }}</td>
                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($status === 'tersedia')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Tersedia</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Habis</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $menu->deskripsi ?? '-' }}</td>
                        <td class="text-end pe-4">
                            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline-flex gap-1" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-outline-warning btn-sm text-dark">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection