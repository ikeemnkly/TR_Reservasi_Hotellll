@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
@php
    $items = $bookings ?? collect();
@endphp

<style>
    .dark-booking-wrap {
        background: #0d0f12;
        color: #f3f4f6;
        min-height: 78vh;
        padding: 32px 24px;
        border-radius: 18px;
    }
    .dark-booking-inner {
        max-width: 1120px;
        margin: 0 auto;
    }
    .dark-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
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
        margin: 0;
    }
    .btn-light-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        color: #111317;
        font-weight: 600;
        font-size: 14px;
        padding: 10px 18px;
        border-radius: 12px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    .btn-light-pill:hover {
        background: #e5e7eb;
        color: #111317;
    }
    .dark-card {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        overflow: hidden;
    }
    .dark-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .dark-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .dark-table th {
        background: #101318;
        color: #9ca3af;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-align: left;
        padding: 14px 18px;
        border-bottom: 1px solid #262b35;
    }
    .dark-table td {
        padding: 16px 18px;
        color: #e5e7eb;
        border-bottom: 1px solid #20242d;
        vertical-align: middle;
    }
    .dark-table tr:last-child td {
        border-bottom: none;
    }
    .dark-table tr:hover td {
        background: #1a1e26;
    }
    .pet-main {
        font-weight: 600;
        color: #ffffff;
    }
    .pet-sub {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 2px;
    }
    .price-text {
        font-weight: 600;
        color: #ffffff;
        white-space: nowrap;
    }
    .status-chip {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #222731;
        color: #f3f4f6;
        border: 1px solid #343b49;
    }
    .status-approved {
        background: #132a22;
        color: #6ee7b7;
        border-color: #1f4d3d;
    }
    .status-cancelled {
        background: #2e1518;
        color: #fca5a5;
        border-color: #572329;
    }
    .action-group {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .btn-dark-sm {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        background: #20252f;
        color: #f9fafb;
        border: 1px solid #323947;
        cursor: pointer;
    }
    .btn-dark-sm:hover {
        background: #2c3340;
        color: #ffffff;
    }
    .btn-danger-sm {
        padding: 6px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        background: #2c1417;
        color: #fca5a5;
        border: 1px solid #532228;
        cursor: pointer;
    }
    .btn-danger-sm:hover {
        background: #3d1a1f;
    }
    .empty-box {
        text-align: center;
        padding: 48px 20px;
        color: #9ca3af;
        font-size: 14px;
    }
</style>

<div class="dark-booking-wrap">
    <div class="dark-booking-inner">
        <div class="dark-header">
            <div>
                <span class="dark-badge">Riwayat &amp; Status</span>
                <h1 class="dark-title">Reservasi Saya</h1>
                <p class="dark-subtitle">Kelola jadwal penitipan hewan peliharaan yang sudah kamu ajukan.</p>
            </div>

            @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                <a href="{{ route('user.bookings.create') }}" class="btn-light-pill">+ Buat Reservasi</a>
            @endif
        </div>

        <div class="dark-card">
            <div class="dark-table-wrap">
                <table class="dark-table">
                    <thead>
                        <tr>
                            <th>Hewan</th>
                            <th>Layanan</th>
                            <th>Jadwal</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $booking)
                            @php
                                $status = strtolower((string) ($booking->status ?? 'pending'));
                                $checkIn = $booking->check_in_date ?? ($booking->start_date ?? '-');
                                $checkOut = $booking->check_out_date ?? ($booking->end_date ?? null);
                                $total = (float) ($booking->total_price ?? ($booking->price ?? 0));
                            @endphp
                            <tr>
                                <td>
                                    <div class="pet-main">{{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan') }}</div>
                                    @if (!empty($booking->pet_type))
                                        <div class="pet-sub">{{ $booking->pet_type }}</div>
                                    @endif
                                </td>
                                <td>{{ $booking->service->name ?? ($booking->service_name ?? 'Layanan') }}</td>
                                <td style="color: #d1d5db;">
                                    {{ $checkIn }}
                                    @if (!empty($checkOut))
                                        <span style="color: #6b7280;">s/d</span> {{ $checkOut }}
                                    @endif
                                </td>
                                <td class="price-text">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                <td>
                                    @if (in_array($status, ['approved', 'confirmed', 'active', 'checked_in', 'completed', 'done']))
                                        <span class="status-chip status-approved">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                    @elseif (in_array($status, ['cancelled', 'canceled', 'rejected']))
                                        <span class="status-chip status-cancelled">{{ ucfirst($status) }}</span>
                                    @else
                                        <span class="status-chip">{{ ucfirst($status) }}</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div class="action-group">
                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.show'))
                                            <a href="{{ route('user.bookings.show', $booking) }}" class="btn-dark-sm">Detail</a>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                                            <a href="{{ route('user.bookings.edit', $booking) }}" class="btn-dark-sm">Edit</a>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                                            <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                                                  onsubmit="return confirm('Yakin ingin membatalkan atau menghapus reservasi ini?');"
                                                  style="display: inline; margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger-sm">Batal</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-box">
                                    Belum ada data reservasi. Klik <strong>+ Buat Reservasi</strong> untuk mulai memesan.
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