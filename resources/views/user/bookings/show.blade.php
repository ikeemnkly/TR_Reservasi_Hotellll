@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $status = strtolower((string) ($booking->status ?? 'pending'));
@endphp

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Detail Reservasi #{{ $booking->id ?? '-' }}</h1>
                    <p class="text-muted mb-0">Informasi lengkap jadwal, layanan, dan biaya reservasi.</p>
                </div>

                @if (in_array($status, ['approved', 'confirmed', 'active', 'checked_in', 'completed', 'done']))
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                @elseif (in_array($status, ['cancelled', 'canceled', 'rejected']))
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                        {{ ucfirst($status) }}
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">
                        {{ ucfirst($status) }}
                    </span>
                @endif
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4 pb-3 border-bottom">
                        <div class="col-sm-6">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Hewan Peliharaan</div>
                            <div class="fw-bold text-dark fs-6">{{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan') }}</div>
                            @if (!empty($booking->pet_type))
                                <div class="small text-muted">{{ $booking->pet_type }}</div>
                            @endif
                        </div>

                        <div class="col-sm-6">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Layanan</div>
                            <div class="fw-bold text-dark fs-6">{{ $booking->service->name ?? ($booking->service_name ?? 'Layanan') }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Check-in</div>
                            <div class="text-dark">{{ $booking->check_in_date ?? ($booking->start_date ?? '-') }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Check-out</div>
                            <div class="text-dark">{{ $booking->check_out_date ?? ($booking->end_date ?? '-') }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-light rounded p-3 my-4">
                        <span class="text-muted fw-medium">Total Biaya</span>
                        <span class="h5 fw-bold text-success mb-0">
                            Rp {{ number_format((float) ($booking->total_price ?? ($booking->price ?? 0)), 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <div class="small text-muted text-uppercase fw-semibold mb-1">Catatan</div>
                        <div class="p-3 rounded border bg-light text-dark small">
                            {{ !empty($booking->notes) ? $booking->notes : 'Tidak ada catatan.' }}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                            <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-secondary">
                                ← Kembali
                            </a>
                        @endif

                        <div class="d-flex gap-2">
                            @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                                <a href="{{ route('user.bookings.edit', $booking) }}" class="btn btn-dark">
                                    Edit
                                </a>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                                <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                                      onsubmit="return confirm('Yakin ingin membatalkan atau menghapus reservasi ini?');"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        Batal
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection