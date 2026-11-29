
@extends('layouts.app')

@section('title', 'Katalog Layanan')

@section('content')
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="mb-4">
            <h1 class="h3 fw-bold text-dark mb-2">Katalog Layanan</h1>
            <p class="text-secondary mb-0">
                Temukan layanan hotel dan grooming yang sesuai untuk hewan peliharaan Anda.
            </p>
        </div>

        {{-- Pencarian dan Filter --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('user.services.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4">
                            <label for="search" class="form-label fw-semibold">
                                Cari Layanan
                            </label>
                            <input
                                type="text"
                                id="search"
                                name="q"
                                value="{{ request('q') }}"
                                class="form-control"
                                placeholder="Masukkan nama layanan..."
                            >
                        </div>

                        <div class="col-md-3">
                            <label for="category" class="form-label fw-semibold">
                                Kategori Hewan
                            </label>
                            <select name="category" id="category" class="form-select">
                                <option value="">Semua Hewan</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}"
                                        @selected(request('category') == $c->id)>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="type" class="form-label fw-semibold">
                                Jenis Layanan
                            </label>
                            <select name="type" id="type" class="form-select">
                                <option value="">Hotel &amp; Grooming</option>
                                @foreach (\App\Models\Service::TYPES as $k => $v)
                                    <option value="{{ $k }}"
                                        @selected(request('type') == $k)>
                                        {{ $v }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                Filter
                            </button>
                            <a href="{{ route('user.services.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Daftar Layanan --}}
        <div class="mb-3">
            <h5 class="fw-semibold mb-1">Daftar Layanan</h5>
            <p class="text-secondary small mb-0">
                Pilih layanan yang ingin Anda pesan.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($services as $s)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">

                        {{-- Gambar Layanan --}}
                        @if ($s->image)
                            <img
                                src="{{ Storage::url($s->image) }}"
                                class="card-img-top"
                                alt="{{ $s->name }}"
                                style="height: 190px; object-fit: cover;"
                            >
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center text-secondary"
                                 style="height: 190px;">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif

                        {{-- Informasi Layanan --}}
                        <div class="card-body p-4">

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $s->category->name }}
                                </span>

                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    {{ $s->type }}
                                </span>
                            </div>

                            <h5 class="fw-semibold mb-2">
                                {{ $s->name }}
                            </h5>

                            <p class="text-secondary small mb-3">
                                {{ $s->description ?: 'Tidak ada deskripsi layanan.' }}
                            </p>

                            <h5 class="fw-bold text-dark mb-3">
                                Rp {{ number_format($s->price, 0, ',', '.') }}
                                <small class="text-secondary fw-normal fs-6">
                                    {{ $s->isHotel() ? '/ hari' : '/ paket' }}
                                </small>
                            </h5>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-secondary small">
                                        Sisa kapasitas hari ini
                                    </span>

                                    <span class="fw-semibold small {{ $s->remaining_today > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $s->remaining_today }} / {{ $s->daily_capacity }}
                                    </span>
                                </div>
                            </div>

                        </div>

                        {{-- Tombol Pesan --}}
                        <div class="card-footer bg-white border-0 px-4 pb-4">
                            <a href="{{ route('user.bookings.create', ['service' => $s->id]) }}"
                               class="btn btn-primary w-100">
                                Pesan Sekarang
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-search text-secondary fs-1"></i>
                            <h5 class="fw-semibold mt-3">Layanan Tidak Ditemukan</h5>
                            <p class="text-secondary mb-3">
                                Tidak ada layanan yang sesuai dengan pencarian Anda.
                            </p>
                            <a href="{{ route('user.services.index') }}"
                               class="btn btn-outline-primary">
                                Tampilkan Semua Layanan
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($services->hasPages())
            <div class="mt-4">
                {{ $services->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
@endsection
