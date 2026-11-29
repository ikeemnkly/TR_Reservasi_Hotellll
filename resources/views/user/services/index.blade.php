@extends('layouts.app')

@section('title', 'Katalog Layanan')

@section('content')
@php
    $serviceList = $services ?? collect();
    $categoryList = $categories ?? collect();
@endphp

<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3 fw-bold text-dark mb-1">Katalog Layanan</h1>
        <p class="text-muted mb-0">Daftar layanan penitipan dan perawatan yang tersedia.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari layanan..." class="form-control">
                </div>

                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($categoryList as $category)
                            <option value="{{ $category->id }}" @selected((int) request('category') === (int) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                    @if ((request('q') !== null && request('q') !== '') || (request('category') !== null && request('category') !== ''))
                        @if (\Illuminate\Support\Facades\Route::has('user.services.index'))
                            <a href="{{ route('user.services.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($serviceList as $service)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-light text-dark border mb-2">
                                {{ $service->category->name ?? 'Layanan' }}
                            </span>
                            <h2 class="h5 fw-bold text-dark mb-2">{{ $service->name }}</h2>
                            <p class="text-muted small mb-0">
                                {{ \Illuminate\Support\Str::limit($service->description, 120) }}
                            </p>
                        </div>

                        <div class="pt-3 mt-4 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Harga</div>
                                <div class="fw-bold text-dark">Rp {{ number_format((float) ($service->price ?? 0), 0, ',', '.') }}</div>
                            </div>

                            @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                                <a href="{{ route('user.bookings.create', ['service_id' => $service->id]) }}"
                                   class="btn btn-sm btn-dark">
                                    Booking
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5 text-muted">
                        Layanan belum ditemukan.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if (method_exists($serviceList, 'links'))
        <div class="mt-4">
            {{ $serviceList->links() }}
        </div>
    @endif
</div>
@endsection