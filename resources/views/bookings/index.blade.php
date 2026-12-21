@extends('rooms.layout')

@section('content')
@php
    $displayChoice = $selectedChoiceName
        ?? ($selectedRoom->name ?? $selectedRoom->nama_ruangan ?? null)
        ?? $selectedTableLabel;
@endphp

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pelanggan.home') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali ke Beranda
            </a>
            <h3 class="mb-0">Booking Saya</h3>
        </div>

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

    @if (!empty($displayChoice))
        <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                @if ($selectionType === 'room')
                    Ruangan terpilih: <strong>{{ $displayChoice }}</strong>. Tidak perlu pilih ruangan lagi—silakan pilih menu & detail booking.
                @elseif ($selectionType === 'table')
                    Meja terpilih: <strong>{{ $displayChoice }}</strong>. Tidak perlu pilih ruangan—silakan pilih menu & detail booking.
                @else
                    Pilihan terpilih: <strong>{{ $displayChoice }}</strong>.
                @endif
            </div>
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-dark">Ganti Pilihan</a>
        </div>
    @endif

    {{-- Form Input Booking (POST) --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-semibold">Buat Booking Baru</div>
        <div class="card-body">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="choice_type" value="{{ old('choice_type', $selectionType) }}">
                <input type="hidden" name="choice_name" value="{{ old('choice_name', $displayChoice) }}">
                <input type="hidden" name="table_label" value="{{ old('table_label', $selectedTableLabel) }}">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Pemesan</label>
                        <input
                            type="text"
                            name="nama_pemesan"
                            class="form-control"
                            value="{{ old('nama_pemesan', auth()->user()?->name) }}"
                            required
                        >
                    </div>

                    @if ($selectionType === 'room')
                        <input type="hidden" name="room_id" value="{{ old('room_id', $selectedRoomId) }}">
                        <div class="col-md-4">
                            <label class="form-label">Ruangan Terpilih</label>
                            <input
                                type="text"
                                class="form-control bg-light"
                                value="{{ $displayChoice }}"
                                readonly
                            >
                        </div>
                    @elseif ($selectionType === 'table')
                        <div class="col-md-4">
                            <label class="form-label">Meja Terpilih</label>
                            <input
                                type="text"
                                class="form-control bg-light"
                                value="{{ $displayChoice }}"
                                readonly
                            >
                        </div>
                    @else
                        <div class="col-md-4">
                            <label class="form-label">Ruangan</label>
                            <select name="room_id" class="form-select">
                                <option value="">-- Pilih Ruangan (Opsional) --</option>
                                @foreach ($rooms as $room)
                                    @php $roomLabel = $room->name ?? $room->nama_ruangan ?? ('Room #' . $room->id); @endphp
                                    <option value="{{ $room->id }}" {{ old('room_id', $selectedRoomId) == $room->id ? 'selected' : '' }}>
                                        {{ $roomLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-md-4">
                        <label class="form-label">Pre-order Menu (dari Admin)</label>
                        <select name="menu_id" class="form-select">
                            <option value="">-- Tanpa Pre-order Menu --</option>
                            @foreach ($menus as $menu)
                                @php
                                    $menuName = $menu->name ?? $menu->nama_menu ?? ('Menu #' . $menu->id);
                                    $menuPrice = $menu->price ?? $menu->harga ?? null;
                                @endphp
                                <option value="{{ $menu->id }}" {{ old('menu_id') == $menu->id ? 'selected' : '' }}>
                                    {{ $menuName }}@if (!is_null($menuPrice)) — Rp{{ number_format((float) $menuPrice, 0, ',', '.') }}@endif
                                </option>
                            @endforeach
                        </select>
                        @if ($menus->isEmpty())
                            <div class="form-text">Daftar menu belum tersedia di database; tetap bisa simpan booking.</div>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Booking</label>
                        <input
                            type="date"
                            name="tanggal_booking"
                            class="form-control"
                            value="{{ old('tanggal_booking') }}"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jam Mulai</label>
                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            value="{{ old('jam_mulai') }}"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jam Selesai</label>
                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            value="{{ old('jam_selesai') }}"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Orang</label>
                        <input
                            type="number"
                            name="jumlah_orang"
                            min="1"
                            class="form-control"
                            value="{{ old('jumlah_orang', 1) }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <input
                            type="text"
                            name="catatan"
                            class="form-control"
                            value="{{ old('catatan') }}"
                            placeholder="Opsional (contoh: minta kursi bayi / alergi kacang)"
                        >
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Booking</button>
                    <a href="{{ route('pelanggan.home') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Booking (GET & DELETE) --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Riwayat Booking Saya</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemesan</th>
                        <th>Lokasi / Ruangan</th>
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
                        @php
                            $lokasi = $booking->room->name
                                ?? $booking->room->nama_ruangan
                                ?? (preg_match('/\[(Meja|Pilihan):\s*([^\]]+)\]/', (string) $booking->catatan, $m) ? $m[2] : '-');
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $booking->nama_pemesan }}</td>
                            <td>{{ $lokasi }}</td>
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