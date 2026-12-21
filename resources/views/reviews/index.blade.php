@extends('rooms.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pelanggan.home') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali ke Beranda
            </a>
            <h3 class="mb-0">Riwayat Booking & Ulasan</h3>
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

    {{-- Riwayat Booking + Tombol Beri Ulasan --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-semibold">Riwayat Booking Saya</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Orang</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Ulasan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $i => $booking)
                        @php $isDone = in_array(strtolower((string) $booking->status), ['completed', 'selesai', 'done'], true); @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $booking->tanggal_booking }}</td>
                            <td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                            <td>{{ $booking->jumlah_orang }}</td>
                            <td>
                                <span class="badge {{ $isDone ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td>{{ $booking->catatan ?? '-' }}</td>
                            <td>
                                @if ($isDone)
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary"
                                        onclick="openReviewForm({{ $booking->id }}, '{{ $booking->tanggal_booking }}')"
                                    >
                                        {{ $booking->review ? 'Edit Ulasan' : 'Beri Ulasan' }}
                                    </button>
                                @else
                                    <span class="text-muted small">Tersedia setelah selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada riwayat booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Kirim Ulasan (muncul saat tombol Beri Ulasan diklik) --}}
    <div id="reviewFormCard" class="card mb-4 shadow-sm" style="display: none;">
        <div class="card-header fw-semibold">
            Kirim Ulasan — Booking <span id="reviewBookingLabel"></span>
        </div>
        <div class="card-body">
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="booking_id" id="reviewBookingId" value="{{ old('booking_id') }}">

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Rating (1 - 5)</label>
                        <select name="rating" class="form-select" required>
                            @for ($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ old('rating', 5) == $r ? 'selected' : '' }}>
                                    {{ $r }} ★
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label">Komentar Ulasan</label>
                        <textarea name="comment" rows="2" class="form-control" placeholder="Ceritakan pengalaman reservasi kamu..." required>{{ old('comment') }}</textarea>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Kirim Ulasan</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="closeReviewForm()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Ulasan yang Sudah Dikirim --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Ulasan yang Sudah Saya Kirim</div>
        <div class="card-body">
            @forelse ($reviews as $review)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <strong>{{ $review->restaurant_name }}</strong>
                            <span class="badge bg-warning text-dark ms-1">{{ $review->rating }} / 5 ★</span>
                            <div class="text-muted small">
                                Booking #{{ $review->booking_id }} • {{ $review->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                    <p class="mb-0 mt-2">{{ $review->comment }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada ulasan yang dikirim.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function openReviewForm(bookingId, tanggal) {
        document.getElementById('reviewBookingId').value = bookingId;
        document.getElementById('reviewBookingLabel').textContent = '#' + bookingId + ' (' + tanggal + ')';
        const card = document.getElementById('reviewFormCard');
        card.style.display = 'block';
        card.scrollIntoView({ behavior: 'smooth' });
    }

    function closeReviewForm() {
        document.getElementById('reviewFormCard').style.display = 'none';
    }
</script>
@endsection