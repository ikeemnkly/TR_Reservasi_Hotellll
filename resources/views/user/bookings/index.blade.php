@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
@php
    $items = $bookings ?? collect();
@endphp

<div class="min-h-screen bg-neutral-950 text-neutral-100 py-8 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">
        <div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 mb-2">
                    Riwayat &amp; Status
                </span>
                <h1 class="text-2xl sm:text-3xl font-semibold text-white tracking-tight">Reservasi Saya</h1>
                <p class="text-sm text-neutral-400 mt-1">Kelola jadwal penitipan hewan peliharaan yang sudah kamu ajukan.</p>
            </div>

            @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
                <a href="{{ route('user.bookings.create') }}"
                   class="rounded-xl bg-white hover:bg-neutral-200 text-neutral-950 px-4 py-2.5 text-sm font-semibold transition shrink-0">
                    + Buat Reservasi
                </a>
            @endif
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-neutral-950 text-neutral-400 text-xs uppercase border-b border-neutral-800">
                        <tr>
                            <th class="py-3.5 px-6 font-medium">Hewan</th>
                            <th class="py-3.5 px-6 font-medium">Layanan</th>
                            <th class="py-3.5 px-6 font-medium">Jadwal</th>
                            <th class="py-3.5 px-6 font-medium">Total Biaya</th>
                            <th class="py-3.5 px-6 font-medium">Status</th>
                            <th class="py-3.5 px-6 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800">
                        @forelse ($items as $booking)
                            @php
                                $status = strtolower((string) ($booking->status ?? 'pending'));
                            @endphp
                            <tr class="hover:bg-neutral-800/50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-medium text-white">
                                        {{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan') }}
                                    </div>
                                    @if (!empty($booking->pet_type))
                                        <div class="text-xs text-neutral-400">{{ $booking->pet_type }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-neutral-300">
                                    {{ $booking->service->name ?? ($booking->service_name ?? 'Layanan') }}
                                </td>
                                <td class="py-4 px-6 text-neutral-300 text-xs sm:text-sm">
                                    {{ $booking->check_in_date ?? ($booking->start_date ?? '-') }}
                                    @if (!empty($booking->check_out_date ?? ($booking->end_date ?? null)))
                                        <span class="text-neutral-500">s/d</span> {{ $booking->check_out_date ?? $booking->end_date }}
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-medium text-white">
                                    Rp {{ number_format((float) ($booking->total_price ?? ($booking->price ?? 0)), 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex rounded-full bg-neutral-800 border border-neutral-700 text-neutral-200 px-3 py-1 text-xs font-medium">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.show'))
                                            <a href="{{ route('user.bookings.show', $booking) }}"
                                               class="rounded-lg border border-neutral-700 bg-neutral-950 hover:bg-neutral-800 px-3 py-1.5 text-xs font-medium text-neutral-200 transition">
                                                Detail
                                            </a>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                                            <a href="{{ route('user.bookings.edit', $booking) }}"
                                               class="rounded-lg bg-neutral-800 hover:bg-neutral-700 px-3 py-1.5 text-xs font-medium text-white transition">
                                                Edit
                                            </a>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                                            <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                                                  onsubmit="return confirm('Yakin ingin membatalkan atau menghapus reservasi ini?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-red-950/80 hover:bg-red-900 border border-red-800/60 text-red-200 px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                                    Batal
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-6 text-center text-sm text-neutral-400">
                                    Belum ada data reservasi. Klik <strong class="text-white">+ Buat Reservasi</strong> untuk mulai memesan.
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