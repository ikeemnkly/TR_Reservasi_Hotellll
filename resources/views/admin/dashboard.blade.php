
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="mb-4">
            <h1 class="h3 fw-bold text-dark mb-2">Dashboard</h1>
            <p class="text-secondary mb-0">
                Ringkasan informasi pengelolaan PetCare.
            </p>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Total Kategori</p>
                        <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Total Layanan</p>
                        <h3 class="fw-bold mb-0">{{ $totalServices }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Layanan Aktif</p>
                        <h3 class="fw-bold text-success mb-0">{{ $activeServices }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Layanan Nonaktif</p>
                        <h3 class="fw-bold text-secondary mb-0">{{ $inactiveServices }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Layanan Terbaru --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 px-4 py-3">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div>
                        <h5 class="fw-semibold mb-1">Layanan Terbaru</h5>
                        <small class="text-secondary">
                            Daftar layanan yang telah ditambahkan.
                        </small>
                    </div>

                    <a href="{{ route('admin.services.index') }}"
                       class="btn btn-outline-primary btn-sm px-3">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">No.</th>
                            <th class="py-3">Nama Layanan</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="pe-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($latestServices as $service)
                            <tr>
                                <td class="ps-4 text-secondary">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $service->name }}
                                </td>

                                <td class="text-secondary">
                                    {{ $service->category->name ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </td>

                                <td class="pe-4 text-center">
                                    @if ($service->is_active)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <p class="fw-semibold text-secondary mb-1">
                                        Belum ada layanan.
                                    </p>
                                    <small class="text-secondary">
                                        Layanan yang ditambahkan akan muncul di sini.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
