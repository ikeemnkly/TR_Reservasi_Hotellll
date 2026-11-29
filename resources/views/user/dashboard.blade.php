
@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
    <div class="container-fluid px-0">

        {{-- Judul Halaman --}}
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">Dashboard User</h1>
                <p class="text-secondary mb-0">
                    Ringkasan informasi reservasi PetCare Anda.
                </p>
            </div>

            <a href="{{ route('user.bookings.create') }}"
               class="btn btn-primary px-3">
                Buat Reservasi
            </a>
        </div>

        {{-- Statistik Reservasi --}}
        <div class="row g-3 mb-4">

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Total Reservasi</p>
                        <h3 class="fw-bold mb-0">{{ $totalBookings }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Pending</p>
                        <h3 class="fw-bold text-warning mb-0">{{ $pendingBookings }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Approved / Completed</p>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $approvedBookings + $completedBookings }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Total Biaya Aktif/Selesai</p>
                        <h3 class="fw-bold mb-0 fs-5">
                            Rp {{ number_format($totalSpent, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Pengajuan Terbaru --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 px-4 py-3">
                <h5 class="fw-semibold mb-1">Pengajuan Terbaru</h5>
                <small class="text-secondary">
                    Daftar reservasi yang telah Anda ajukan.
                </small>
            </div>

            <div class="card-body px-4">
                @forelse ($latestBookings as $item)

                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 py-3 border-bottom">

                        <div>
                            <h6 class="fw-semibold mb-1">
                                {{ $item->pet_name }} — {{ $item->service->name ?? '-' }}
                            </h6>

                            <p class="text-secondary small mb-0">
                                {{ $item->start_date->format('d M Y') }}
                                s/d
                                {{ $item->end_date->format('d M Y') }}
                                ({{ $item->days }} hari)
                            </p>
                        </div>

                        <div class="text-md-end">
                            @php
                                $statusClass = match($item->status) {
                                    'approved' => 'bg-success bg-opacity-10 text-success',
                                    'completed' => 'bg-primary bg-opacity-10 text-primary',
                                    'pending' => 'bg-warning bg-opacity-10 text-warning',
                                    'rejected', 'cancelled' => 'bg-danger bg-opacity-10 text-danger',
                                    default => 'bg-secondary bg-opacity-10 text-secondary',
                                };
                            @endphp

                            <span class="badge {{ $statusClass }} px-3 py-2">
                                {{ ucfirst($item->status) }}
                            </span>

                            <p class="fw-semibold mb-0 mt-2">
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                @empty
                    <div class="text-center py-5">
                        <h6 class="fw-semibold text-secondary mb-1">
                            Belum Ada Reservasi
                        </h6>
                        <p class="text-secondary small mb-3">
                            Reservasi yang Anda ajukan akan muncul di sini.
                        </p>
                        <a href="{{ route('user.bookings.create') }}"
                           class="btn btn-outline-primary btn-sm">
                            Buat Reservasi
                        </a>
                    </div>
                @endforelse
            </div>

        </div>

    </div>
@endsection
