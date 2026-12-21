@extends('rooms.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pelanggan.home') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali ke Beranda
            </a>
            <h3 class="mb-0">Restoran Favorit Saya</h3>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3">
        @forelse ($favorites as $fav)
            <div class="col-md-6">
                <div class="card h-100 border-warning shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">★ Favorit</span>
                        <h5 class="card-title mb-1">{{ $fav->restaurant_name }}</h5>
                        <p class="card-text text-muted mb-3">{{ $fav->restaurant_desc ?? '-' }}</p>

                        <form action="{{ route('favorites.destroy', $fav->id) }}" method="POST" onsubmit="return confirm('Hapus dari favorit?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus dari Favorit</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center text-muted">
                    Belum ada restoran favorit. Silakan pilih dari <a href="{{ route('pelanggan.home') }}">Beranda</a>.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection