@extends('layouts.app')

@section('title', 'Dashboard Admin - Foodvation')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Dashboard Admin</h1>
        <p class="text-muted mb-0">Ringkasan operasional ruangan, meja, dan menu.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card fv-card h-100" style="border-left: 5px solid var(--fv-leaf);">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Status Ruangan</div>
                    <div class="display-6 fw-bold mt-1">{{ $fullRooms }} <span class="fs-5 text-muted fw-normal">/ {{ $totalRooms }} penuh</span></div>
                    <div class="small text-secondary mt-2">Total ruangan terdaftar di sistem</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card fv-card h-100" style="border-left: 5px solid var(--fv-gold);">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Ketersediaan Meja</div>
                    <div class="display-6 fw-bold mt-1">{{ $availableTables }} <span class="fs-5 text-muted fw-normal">tersedia</span></div>
                    <div class="small text-secondary mt-2">{{ $occupiedTables }} meja sedang terisi atau dipesan</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card fv-card h-100" style="border-left: 5px solid var(--fv-leaf);">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Menu Aktif</div>
                    <div class="display-6 fw-bold mt-1">{{ $availableMenus }} <span class="fs-5 text-muted fw-normal">/ {{ $totalMenus }} menu</span></div>
                    <div class="small text-secondary mt-2">Siap tampil untuk pelanggan</div>
                </div>
            </div>
        </div>
    </div>
@endsection