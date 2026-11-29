@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
@php
    $recentBookings = $bookings ?? ($recentBookings ?? collect());
    $totalCount = $totalBookings ?? (method_exists($recentBookings, 'count') ? $recentBookings->count() : 0);
    $activeCount = $activeBookings ?? 0;
    $doneCount = $completedBookings ?? 0;
@endphp

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan informasi reservasi dan layanan PetCare untuk akunmu.</p>
        </div>

        <div class="d-flex gap-2">
            @if (\Illuminate\Support\Facades\Route::has('user.services.index'))
                <a href="{{ route('user.services.index') }}" class="btn btn-outline-dark">
                    Katalog Layanan
                </a>
            @endif
            @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                <a href="{{ route('user.bookings.create') }}" class="btn btn-dark">
                    + Buat Reservasi
                </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Reservasi</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $totalCount }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Reservasi Aktif / Pending</div>
                    <div class="h3 fw-bold text-success mb-0">{{ $activeCount }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Selesai</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $doneCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold text-dark mb-0">Reservasi Terbaru</h2>
                <small class="text-muted">Daftar reservasi terakhirmu.</small>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                <a href="{{ route('user.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                    Lihat Semua
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">No.</th>
                        <th>Hewan</th>
                        <th>Layanan</th>
                        <th>Check-in</th>
                        <th>Total</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $item)
                        @php
                            $status = strtolower((string) ($item->status ?? 'pending'));
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{ $item->pet_name ?? ($item->animal_name ?? 'Hewan') }}</td>
                            <td class="text-dark">{{ $item->service->name ?? ($item->service_name ?? 'Layanan') }}</td>
                            <td class="text-muted">{{ $item->check_in_date ?? ($item->start_date ?? '-') }}</td>
                            <td class="fw-semibold text-dark">
                                Rp {{ number_format((float) ($item->total_price ?? ($item->price ?? 0)), 0, ',', '.') }}
                            </td>
                            <td class="pe-4">
                                @if (in_array($status, ['approved', 'confirmed', 'active', 'checked_in', 'completed', 'done']))
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada reservasi terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection