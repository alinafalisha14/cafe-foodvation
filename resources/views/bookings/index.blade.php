@extends('rooms.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Booking Saya</h3>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!empty($selectedChoiceName))
    <div class="alert alert-info">
        Pilihan terpilih: <strong>{{ $selectedChoiceName }}</strong>. Silakan lengkapi detail booking di bawah ini.
    </div>
@endif

    {{-- Form Input Booking (POST) --}}
    <div class="card mb-4">
        <div class="card-header">Buat Booking Baru</div>
        <div class="card-body">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', auth()->user()->name) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ruangan</label>
                        <select name="room_id" class="form-select">
                            <option value="">-- Pilih Ruangan (Opsional) --</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->name ?? $room->nama_ruangan ?? 'Room #' . $room->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Booking</label>
                        <input type="date" name="tanggal_booking" class="form-control" value="{{ old('tanggal_booking') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jumlah Orang</label>
                        <input type="number" name="jumlah_orang" min="1" class="form-control" value="{{ old('jumlah_orang', 1) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Catatan</label>
                        <input type="text" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Opsional">
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Simpan Booking</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Booking (GET & DELETE) --}}
    <div class="card">
        <div class="card-header">Riwayat Booking Saya</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemesan</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Orang</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $booking->nama_pemesan }}</td>
                            <td>{{ $booking->room->name ?? $booking->room->nama_ruangan ?? '-' }}</td>
                            <td>{{ $booking->tanggal_booking }}</td>
                            <td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                            <td>{{ $booking->jumlah_orang }}</td>
                            <td><span class="badge bg-secondary">{{ $booking->status }}</span></td>
                            <td>{{ $booking->catatan ?? '-' }}</td>
                            <td>
                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Hapus booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection