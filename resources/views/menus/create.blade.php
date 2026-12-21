@extends('layouts.app')

@section('title', 'Tambah Menu - FOODVATION')

@section('content')
<div class="card fv-card mx-auto" style="max-width: 640px;">
    <div class="fv-card-header">
        <h1 class="h5 fw-bold mb-0">Tambah Menu Baru</h1>
    </div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('menus.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Menu</label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" class="form-control" placeholder="Contoh: Makanan / Minuman" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" min="0" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Status</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ old('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-fv">Simpan Menu</button>
                <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
