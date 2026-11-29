@extends('layouts.app')

@section('title', 'Daftar Layanan')

@section('content')
@php
    $serviceList = $services ?? collect();
    $categoryList = $categories ?? collect();
@endphp

<style>
    .dark-srv-wrap {
        background: #0d0f12;
        color: #f3f4f6;
        min-height: 78vh;
        padding: 32px 24px;
        border-radius: 18px;
    }
    .dark-srv-inner {
        max-width: 1120px;
        margin: 0 auto;
    }
    .dark-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        color: #e5e7eb;
        background: #1b1f26;
        border: 1px solid #2e3440;
        padding: 5px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .dark-title {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px 0;
    }
    .dark-subtitle {
        font-size: 14px;
        color: #9ca3af;
        margin: 0 0 24px 0;
    }
    .srv-filter-card {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 26px;
    }
    .srv-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
        align-items: center;
    }
    .srv-input,
    .srv-select {
        width: 100%;
        box-sizing: border-box;
        background: #0d0f12;
        color: #ffffff;
        border: 1px solid #2d3340;
        border-radius: 11px;
        padding: 10px 14px;
        font-size: 14px;
    }
    .srv-input:focus,
    .srv-select:focus {
        outline: none;
        border-color: #9ca3af;
    }
    .srv-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-srv-light {
        background: #ffffff;
        color: #111317;
        border: none;
        border-radius: 11px;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-srv-light:hover {
        background: #e5e7eb;
    }
    .btn-srv-reset {
        display: inline-block;
        background: #0d0f12;
        color: #d1d5db;
        border: 1px solid #2e3440;
        border-radius: 11px;
        padding: 10px 14px;
        font-size: 13px;
        text-decoration: none;
    }
    .srv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 18px;
    }
    .srv-card {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .srv-card:hover {
        border-color: #3b4354;
    }
    .srv-cat-pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        color: #e5e7eb;
        background: #212630;
        border: 1px solid #323947;
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .srv-name {
        font-size: 18px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 8px 0;
    }
    .srv-desc {
        font-size: 13px;
        color: #9ca3af;
        line-height: 1.55;
        margin: 0;
    }
    .srv-foot {
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px solid #242933;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .srv-price-label {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #9ca3af;
    }
    .srv-price-val {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
    }
    .btn-srv-book {
        display: inline-block;
        background: #ffffff;
        color: #111317;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-srv-book:hover {
        background: #e5e7eb;
        color: #111317;
    }
    .srv-empty {
        grid-column: 1 / -1;
        background: #15181e;
        border: 1px dashed #323947;
        border-radius: 16px;
        padding: 44px 20px;
        text-align: center;
        color: #9ca3af;
        font-size: 14px;
    }
</style>

<div class="dark-srv-wrap">
    <div class="dark-srv-inner">
        <span class="dark-badge">Katalog Penitipan &amp; Perawatan</span>
        <h1 class="dark-title">Daftar Layanan</h1>
        <p class="dark-subtitle">Pilih paket menginap atau perawatan terbaik sesuai kebutuhan hewan peliharaanmu.</p>

        <form method="GET" class="srv-filter-card">
            <div class="srv-filter-grid">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari layanan..."
                    class="srv-input"
                >

                <select name="category" class="srv-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categoryList as $category)
                        <option value="{{ $category->id }}" @selected((int) request('category') === (int) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <div class="srv-filter-actions">
                    <button type="submit" class="btn-srv-light">Filter</button>
                    @if (request()->filled('q') || request()->filled('category'))
                        @if (\Illuminate\Support\Facades\Route::has('user.services.index'))
                            <a href="{{ route('user.services.index') }}" class="btn-srv-reset">Reset</a>
                        @endif
                    @endif
                </div>
            </div>
        </form>

        <div class="srv-grid">
            @forelse ($serviceList as $service)
                <div class="srv-card">
                    <div>
                        <span class="srv-cat-pill">{{ $service->category->name ?? 'Layanan' }}</span>
                        <h2 class="srv-name">{{ $service->name }}</h2>
                        <p class="srv-desc">{{ \Illuminate\Support\Str::limit($service->description, 120) }}</p>
                    </div>

                    <div class="srv-foot">
                        <div>
                            <span class="srv-price-label">Tarif</span>
                            <span class="srv-price-val">Rp {{ number_format((float) ($service->price ?? 0), 0, ',', '.') }}</span>
                        </div>

                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                            <a href="{{ route('user.bookings.create', ['service_id' => $service->id]) }}" class="btn-srv-book">
                                Pilih Layanan
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="srv-empty">
                    Layanan belum ditemukan. Coba ubah kata kunci atau pilih kategori lain.
                </div>
            @endforelse
        </div>

        @if (method_exists($serviceList, 'links'))
            <div style="margin-top: 24px;">
                {{ $serviceList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection