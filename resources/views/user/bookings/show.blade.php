@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $status = strtolower((string) ($booking->status ?? 'pending'));
@endphp

<style>
    .dark-show-wrap {
        background: #0d0f12;
        color: #f3f4f6;
        min-height: 78vh;
        padding: 32px 24px;
        border-radius: 18px;
    }
    .dark-show-box {
        max-width: 760px;
        margin: 0 auto;
    }
    .dark-show-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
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
        margin-bottom: 8px;
    }
    .dark-title {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin: 0;
    }
    .dark-panel {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        padding: 26px;
    }
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #242933;
    }
    .detail-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #9ca3af;
        margin-bottom: 5px;
    }
    .detail-value {
        font-size: 15px;
        font-weight: 600;
        color: #ffffff;
    }
    .price-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: #0d0f12;
        border: 1px solid #242933;
        border-radius: 13px;
        padding: 16px 18px;
        margin: 20px 0;
    }
    .notes-box {
        background: #0d0f12;
        border: 1px solid #242933;
        border-radius: 13px;
        padding: 14px 16px;
        font-size: 14px;
        color: #d1d5db;
        line-height: 1.6;
    }
    .detail-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #242933;
    }
    .btn-dark-link {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 11px;
        background: #20252f;
        color: #ffffff;
        border: 1px solid #323947;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .btn-light-link {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 11px;
        background: #ffffff;
        color: #111317;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .btn-danger-link {
        padding: 10px 16px;
        border-radius: 11px;
        background: #2c1417;
        color: #fca5a5;
        border: 1px solid #532228;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="dark-show-wrap">
    <div class="dark-show-box">
        <div class="dark-show-top">
            <div>
                <span class="dark-badge">Detail Reservasi</span>
                <h1 class="dark-title">Reservasi #{{ $booking->id ?? '-' }}</h1>
            </div>

            <span style="padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #222731; color: #ffffff; border: 1px solid #343b49;">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>

        <div class="dark-panel">
            <div class="detail-grid">
                <div>
                    <div class="detail-label">Hewan Peliharaan</div>
                    <div class="detail-value">{{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan Peliharaan') }}</div>
                    @if (!empty($booking->pet_type))
                        <div style="font-size: 12px; color: #9ca3af; margin-top: 3px;">{{ $booking->pet_type }}</div>
                    @endif
                </div>

                <div>
                    <div class="detail-label">Layanan Dipilih</div>
                    <div class="detail-value">{{ $booking->service->name ?? ($booking->service_name ?? 'Paket Layanan') }}</div>
                </div>

                <div>
                    <div class="detail-label">Tanggal Check-in</div>
                    <div class="detail-value">{{ $booking->check_in_date ?? ($booking->start_date ?? '-') }}</div>
                </div>

                <div>
                    <div class="detail-label">Tanggal Check-out</div>
                    <div class="detail-value">{{ $booking->check_out_date ?? ($booking->end_date ?? '-') }}</div>
                </div>
            </div>

            <div class="price-strip">
                <span style="font-size: 14px; color: #9ca3af; font-weight: 500;">Total Biaya</span>
                <span style="font-size: 20px; font-weight: 700; color: #ffffff;">
                    Rp {{ number_format((float) ($booking->total_price ?? ($booking->price ?? 0)), 0, ',', '.') }}
                </span>
            </div>

            <div>
                <div class="detail-label">Catatan Tambahan</div>
                <div class="notes-box">
                    {{ !empty($booking->notes) ? $booking->notes : 'Tidak ada catatan khusus.' }}
                </div>
            </div>

            <div class="detail-footer">
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                    <a href="{{ route('user.bookings.index') }}" class="btn-dark-link">← Kembali ke Daftar</a>
                @endif

                <div style="display: flex; align-items: center; gap: 8px;">
                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                        <a href="{{ route('user.bookings.edit', $booking) }}" class="btn-light-link">Edit Reservasi</a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                        <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                              onsubmit="return confirm('Yakin ingin menghapus atau membatalkan reservasi ini?');"
                              style="display: inline; margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-link">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection