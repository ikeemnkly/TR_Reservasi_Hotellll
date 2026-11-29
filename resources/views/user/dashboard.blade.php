@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
@php
    $recentBookings = $bookings ?? ($recentBookings ?? collect());
    $totalCount = $totalBookings ?? (method_exists($recentBookings, 'count') ? $recentBookings->count() : 0);
    $activeCount = $activeBookings ?? 0;
    $doneCount = $completedBookings ?? 0;
@endphp

<style>
    .dark-dash-wrap {
        background: #0d0f12;
        color: #f3f4f6;
        min-height: 78vh;
        padding: 32px 24px;
        border-radius: 18px;
    }
    .dark-dash-inner {
        max-width: 1120px;
        margin: 0 auto;
    }
    .dash-hero {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 18px;
        padding: 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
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
    .dash-title {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px 0;
    }
    .dash-sub {
        font-size: 14px;
        color: #9ca3af;
        margin: 0;
        max-width: 560px;
    }
    .dash-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .btn-dash-ghost {
        display: inline-block;
        background: #0d0f12;
        color: #f3f4f6;
        border: 1px solid #2e3440;
        border-radius: 11px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-dash-ghost:hover {
        background: #20252f;
        color: #ffffff;
    }
    .btn-dash-primary {
        display: inline-block;
        background: #ffffff;
        color: #111317;
        border-radius: 11px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }
    .btn-dash-primary:hover {
        background: #e5e7eb;
        color: #111317;
    }
    .dash-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-stat-card {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        padding: 20px;
    }
    .dash-stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #9ca3af;
        font-weight: 700;
    }
    .dash-stat-num {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin: 8px 0 4px 0;
    }
    .dash-stat-hint {
        font-size: 12px;
        color: #9ca3af;
        margin: 0;
    }
    .dash-table-card {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        overflow: hidden;
    }
    .dash-table-head {
        padding: 18px 22px;
        border-bottom: 1px solid #262b35;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .dash-table th {
        background: #101318;
        color: #9ca3af;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-align: left;
        padding: 13px 20px;
        border-bottom: 1px solid #262b35;
    }
    .dash-table td {
        padding: 15px 20px;
        color: #e5e7eb;
        border-bottom: 1px solid #20242d;
    }
    .dash-table tr:last-child td {
        border-bottom: none;
    }
    .dash-chip {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #222731;
        color: #f3f4f6;
        border: 1px solid #343b49;
    }
</style>

<div class="dark-dash-wrap">
    <div class="dark-dash-inner">
        <div class="dash-hero">
            <div>
                <span class="dark-badge">Area Member</span>
                <h1 class="dash-title">Halo, {{ auth()->user()->name ?? 'Pemilik Hewan' }}!</h1>
                <p class="dash-sub">Pantau status reservasi, jelajahi layanan penitipan &amp; perawatan, atau buat pemesanan baru.</p>
            </div>

            <div class="dash-actions">
                @if (\Illuminate\Support\Facades\Route::has('user.services.index'))
                    <a href="{{ route('user.services.index') }}" class="btn-dash-ghost">Lihat Layanan</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                    <a href="{{ route('user.bookings.create') }}" class="btn-dash-primary">+ Buat Reservasi</a>
                @endif
            </div>
        </div>

        <div class="dash-stats">
            <div class="dash-stat-card">
                <div class="dash-stat-label">Total Reservasi</div>
                <div class="dash-stat-num">{{ $totalCount }}</div>
                <p class="dash-stat-hint">Seluruh riwayat pemesananmu</p>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-label">Sedang Diproses / Aktif</div>
                <div class="dash-stat-num">{{ $activeCount }}</div>
                <p class="dash-stat-hint">Menunggu konfirmasi atau berjalan</p>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-label">Selesai</div>
                <div class="dash-stat-num">{{ $doneCount }}</div>
                <p class="dash-stat-hint">Reservasi yang telah rampung</p>
            </div>
        </div>

        <div class="dash-table-card">
            <div class="dash-table-head">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #ffffff; margin: 0;">Reservasi Terbaru</h2>
                    <p style="font-size: 12px; color: #9ca3af; margin: 3px 0 0 0;">Ringkasan jadwal terakhirmu</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                    <a href="{{ route('user.bookings.index') }}" style="font-size: 13px; font-weight: 600; color: #ffffff; text-decoration: underline;">
                        Lihat semua
                    </a>
                @endif
            </div>

            <div style="width: 100%; overflow-x: auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Hewan</th>
                            <th>Layanan</th>
                            <th>Check-in</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $item)
                            @php
                                $status = strtolower((string) ($item->status ?? 'pending'));
                            @endphp
                            <tr>
                                <td style="font-weight: 600; color: #ffffff;">
                                    {{ $item->pet_name ?? ($item->animal_name ?? 'Hewan') }}
                                </td>
                                <td>{{ $item->service->name ?? ($item->service_name ?? 'Layanan') }}</td>
                                <td>{{ $item->check_in_date ?? ($item->start_date ?? '-') }}</td>
                                <td style="font-weight: 600; color: #ffffff;">
                                    Rp {{ number_format((float) ($item->total_price ?? ($item->price ?? 0)), 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="dash-chip">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 36px 16px; color: #9ca3af;">
                                    Belum ada reservasi terbaru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection