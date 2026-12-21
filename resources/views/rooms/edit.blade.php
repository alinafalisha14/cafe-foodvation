@extends('layouts.app')

@section('title', 'Edit Ruangan - FOODVATION')

@section('content')
<div class="card fv-card mx-auto" style="max-width: 680px;">
    <div class="fv-card-header">
        <h1 class="h5 fw-bold mb-0">Edit Data Ruangan</h1>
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

        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Ruangan</label>
                <input type="text" name="nama_ruangan" class="form-control" value="{{ old('nama_ruangan', $room->nama_ruangan) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Kapasitas (Orang)</label>
                <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $room->kapasitas) }}" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $room->deskripsi) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Status</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia" {{ old('status', $room->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="penuh" {{ old('status', $room->status) == 'penuh' ? 'selected' : '' }}>Penuh</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-fv">Update</button>
                <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
