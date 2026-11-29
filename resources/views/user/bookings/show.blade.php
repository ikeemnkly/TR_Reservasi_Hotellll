@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $status = strtolower((string) ($booking->status ?? 'pending'));
@endphp

<div class="min-h-screen bg-neutral-950 text-neutral-100 py-8 px-4 sm:px-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 mb-2">
                    Detail Reservasi
                </span>
                <h1 class="text-2xl sm:text-3xl font-semibold text-white tracking-tight">
                    Reservasi #{{ $booking->id ?? '-' }}
                </h1>
                <p class="text-sm text-neutral-400 mt-1">
                    Rincian hewan peliharaan, jadwal penitipan, dan total biaya reservasi.
                </p>
            </div>

            <span class="inline-flex self-start sm:self-auto rounded-full bg-neutral-800 border border-neutral-700 text-neutral-200 px-3.5 py-1.5 text-xs font-medium">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 sm:p-7 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pb-5 border-b border-neutral-800 text-sm">
                <div>
                    <span class="block text-xs uppercase tracking-wider text-neutral-400 mb-1">Hewan Peliharaan</span>
                    <p class="font-semibold text-white text-base">
                        {{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan Peliharaan') }}
                    </p>
                    @if (!empty($booking->pet_type))
                        <p class="text-xs text-neutral-400 mt-0.5">{{ $booking->pet_type }}</p>
                    @endif
                </div>

                <div>
                    <span class="block text-xs uppercase tracking-wider text-neutral-400 mb-1">Layanan Dipilih</span>
                    <p class="font-semibold text-white text-base">
                        {{ $booking->service->name ?? ($booking->service_name ?? 'Paket Layanan') }}
                    </p>
                    @if (!empty($booking->service->category->name))
                        <p class="text-xs text-neutral-400 mt-0.5">{{ $booking->service->category->name }}</p>
                    @endif
                </div>

                <div>
                    <span class="block text-xs uppercase tracking-wider text-neutral-400 mb-1">Tanggal Check-in</span>
                    <p class="font-medium text-neutral-200">
                        {{ $booking->check_in_date ?? ($booking->start_date ?? '-') }}
                    </p>
                </div>

                <div>
                    <span class="block text-xs uppercase tracking-wider text-neutral-400 mb-1">Tanggal Check-out</span>
                    <p class="font-medium text-neutral-200">
                        {{ $booking->check_out_date ?? ($booking->end_date ?? '-') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-neutral-950 border border-neutral-800 rounded-2xl p-4">
                <span class="text-sm font-medium text-neutral-400">Total Estimasi / Biaya</span>
                <span class="text-xl font-semibold text-white">
                    Rp {{ number_format((float) ($booking->total_price ?? ($booking->price ?? 0)), 0, ',', '.') }}
                </span>
            </div>

            <div>
                <span class="block text-xs uppercase tracking-wider text-neutral-400 mb-1.5">Catatan Tambahan</span>
                <div class="rounded-xl bg-neutral-950 border border-neutral-800 p-4 text-sm text-neutral-300 leading-relaxed">
                    {{ !empty($booking->notes) ? $booking->notes : 'Tidak ada catatan khusus.' }}
                </div>
            </div>

            <div class="pt-4 border-t border-neutral-800 flex flex-wrap items-center justify-between gap-3">
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                    <a href="{{ route('user.bookings.index') }}"
                       class="rounded-xl border border-neutral-700 bg-neutral-950 hover:bg-neutral-800 text-neutral-200 px-4 py-2.5 text-sm font-medium transition">
                        ← Kembali ke Daftar
                    </a>
                @endif

                <div class="flex items-center gap-2.5">
                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                        <a href="{{ route('user.bookings.edit', $booking) }}"
                           class="rounded-xl bg-white hover:bg-neutral-200 text-neutral-950 px-4 py-2.5 text-sm font-semibold transition">
                            Edit Reservasi
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                        <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                              onsubmit="return confirm('Yakin ingin menghapus atau membatalkan reservasi ini?');"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-xl bg-red-950/80 hover:bg-red-900 border border-red-800/60 text-red-200 px-4 py-2.5 text-sm font-medium transition cursor-pointer">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection