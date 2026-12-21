@extends('rooms.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-0">Beranda Restoran</h3>
            <small class="text-muted">
                Halo, {{ auth()->user()?->name ?? 'Pelanggan' }} — pilih restoran untuk melihat meja & ruangan.
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('favorites.index') }}" class="btn btn-outline-warning btn-sm">Favorit Saya</a>
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-primary btn-sm">Riwayat Booking</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 1. 2 CARD RESTORAN --}}
    <div class="row g-3 mb-4">
        @foreach ($restaurants as $index => $resto)
            @php
                $fav = $favoritesByName->get($resto['name']);
            @endphp
            <div class="col-md-6">
                <div class="card h-100 shadow-sm {{ $fav ? 'border-warning' : 'border-primary' }}">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div
                            role="button"
                            tabindex="0"
                            style="cursor: pointer;"
                            onclick="toggleChoices('{{ $resto['name'] }}')"
                        >
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">Restoran {{ $index + 1 }}</span>
                                @if ($fav)
                                    <span class="badge bg-warning text-dark">★ Favorit</span>
                                @endif
                            </div>
                            <h4 class="card-title mb-1">{{ $resto['name'] }}</h4>
                            <p class="card-text text-muted mb-2">{{ $resto['desc'] }}</p>
                            <small class="text-primary fw-semibold">Klik untuk tampilkan meja & ruangan →</small>
                        </div>

                        <div class="mt-3 pt-2 border-top">
                            @if ($fav)
                                <form action="{{ route('favorites.destroy', $fav->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-warning">★ Hapus Favorit</button>
                                </form>
                            @else
                                <form action="{{ route('favorites.store') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="restaurant_name" value="{{ $resto['name'] }}">
                                    <input type="hidden" name="restaurant_desc" value="{{ $resto['desc'] }}">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">☆ Favoritkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- 2. AREA MEJA & RUANGAN (MUNCUL SAAT CARD RESTORAN DIKLIK) --}}
    <div id="choicesSection" style="display: none;">
        <hr class="my-4">
        <div class="alert alert-light border mb-3">
            Menampilkan meja & ruangan untuk: <strong id="selectedRestoTitle">Restoran</strong>
        </div>

        {{-- 2 CARD MEJA --}}
        <h5 class="mb-3">Pilihan Meja (2 Card)</h5>
        <div class="row g-3 mb-4">
            @if ($tables->count() > 0)
                @foreach ($tables->take(2) as $table)
                    @php
                        $namaMeja = $table->name ?? $table->nama_meja ?? $table->nomor_meja ?? ('Meja #' . $table->id);
                        $kapasitasMeja = $table->capacity ?? $table->kapasitas ?? 2;
                        $tableParams = ['table_label' => $namaMeja, 'choice_name' => $namaMeja];
                        if (isset($table->id)) {
                            $tableParams['table_id'] = $table->id;
                        }
                    @endphp
                    <div class="col-md-6">
                        <a href="{{ route('bookings.index', $tableParams) }}" class="text-decoration-none text-dark">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <span class="badge bg-secondary mb-2">Meja</span>
                                    <h5 class="card-title mb-1">{{ $namaMeja }}</h5>
                                    <p class="card-text text-muted mb-0">
                                        Kapasitas: {{ $kapasitasMeja }} orang • Klik untuk booking
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @else
                <div class="col-md-6">
                    <a href="{{ route('bookings.index', ['table_label' => 'Meja A1', 'choice_name' => 'Meja A1']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-secondary mb-2">Meja</span>
                                <h5 class="card-title mb-1">Meja A1</h5>
                                <p class="card-text text-muted mb-0">Area dekat jendela • 2 orang • Klik untuk booking</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('bookings.index', ['table_label' => 'Meja B2', 'choice_name' => 'Meja B2']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-secondary mb-2">Meja</span>
                                <h5 class="card-title mb-1">Meja B2</h5>
                                <p class="card-text text-muted mb-0">Area tengah santai • 4 orang • Klik untuk booking</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        </div>

        {{-- 2 CARD RUANGAN --}}
        <h5 class="mb-3">Pilihan Ruangan (2 Card)</h5>
        <div class="row g-3">
            @if ($rooms->count() > 0)
                @foreach ($rooms->take(2) as $room)
                    @php
                        $namaRuangan = $room->name ?? $room->nama_ruangan ?? ('Ruangan #' . $room->id);
                        $kapasitasRuangan = $room->capacity ?? $room->kapasitas ?? null;
                    @endphp
                    <div class="col-md-6">
                        <a href="{{ route('bookings.index', ['room_id' => $room->id, 'choice_name' => $namaRuangan]) }}" class="text-decoration-none text-dark">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Ruangan</span>
                                    <h5 class="card-title mb-1">{{ $namaRuangan }}</h5>
                                    <p class="card-text text-muted mb-0">
                                        @if ($kapasitasRuangan)
                                            Kapasitas: {{ $kapasitasRuangan }} orang •
                                        @endif
                                        Klik untuk booking
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @else
                <div class="col-md-6">
                    <a href="{{ route('bookings.index', ['choice_name' => 'VIP Room 1']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">Ruangan</span>
                                <h5 class="card-title mb-1">VIP Room 1</h5>
                                <p class="card-text text-muted mb-0">Ruangan privat ber-AC • Klik untuk booking</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('bookings.index', ['choice_name' => 'Meeting Lounge']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">Ruangan</span>
                                <h5 class="card-title mb-1">Meeting Lounge</h5>
                                <p class="card-text text-muted mb-0">Cocok untuk kumpul & diskusi • Klik untuk booking</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function toggleChoices(restoName) {
        const section = document.getElementById('choicesSection');
        const title = document.getElementById('selectedRestoTitle');
        const currentResto = title.textContent;

        if (section.style.display === 'none' || currentResto !== restoName) {
            title.textContent = restoName;
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    }
</script>
@endsection