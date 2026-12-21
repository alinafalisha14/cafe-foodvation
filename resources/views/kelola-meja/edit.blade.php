@extends('layouts.app')

@section('title', 'Edit Meja - FOODVATION')

@section('content')
<div class="card fv-card mx-auto" style="max-width: 640px;">
    <div class="fv-card-header">
        <h1 class="h5 fw-bold mb-0">Edit Meja</h1>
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

        <form action="{{ route('kelola-mejas.update', $kelolaMeja->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-medium">Nomor Meja</label>
                <input type="text" name="nomor_meja" value="{{ old('nomor_meja', $kelolaMeja->nomor_meja) }}" required class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Ruangan (Opsional)</label>
                <select name="room_id" class="form-select">
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $kelolaMeja->room_id) == $room->id ? 'selected' : '' }}>
                            {{ $room->nama_ruangan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $kelolaMeja->kapasitas) }}" min="1" required class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Status</label>
                <select name="status" required class="form-select">
                    <option value="tersedia" {{ old('status', $kelolaMeja->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipesan" {{ old('status', $kelolaMeja->status) == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                    <option value="terisi" {{ old('status', $kelolaMeja->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-fv">Perbarui</button>
                <a href="{{ route('kelola-mejas.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
