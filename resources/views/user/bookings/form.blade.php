@extends('layouts.app')

@php
    $isEdit = isset($booking) &&$booking;
    $availableServices =$services ?? collect();
    $selectedServiceId = old('service_id',$booking->service_id ?? request('service_id'));
@endphp

@section('title', $isEdit ? 'Edit Reservasi' : 'Buat Reservasi')

@section('content')
<div class="min-h-screen bg-neutral-950 text-neutral-100 py-8 px-4 sm:px-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 mb-2">
                Formulir Penitipan &amp; Layanan
            </span>
            <h1 class="text-2xl sm:text-3xl font-semibold text-white tracking-tight">
                {{ $isEdit ? 'Edit Reservasi Pet Hotel' : 'Buat Reservasi Pet Hotel' }}
            </h1>
            <p class="text-sm text-neutral-400 mt-1">
                Lengkapi informasi hewan peliharaan serta jadwal check-in dan check-out.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-950/70 border border-red-800/70 p-4 text-sm text-red-200">
                <p class="font-medium mb-1.5">Periksa kembali isian berikut:</p>
                <ul class="list-disc pl-5 space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as$error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEdit ? route('user.bookings.update', $booking) : route('user.bookings.store') }}"
            enctype="multipart/form-data"
            class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 sm:p-7 space-y-5"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="pet_name" class="block text-sm font-medium text-neutral-200 mb-1.5">
                        Nama Hewan Peliharaan
                    </label>
                    <input
                        id="pet_name"
                        type="text"
                        name="pet_name"
                        value="{{ old('pet_name', $booking->pet_name ?? '') }}"
                        placeholder="Contoh: Mochi"
                        required
                        class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-neutral-400"
                    >
                </div>

                <div>
                    <label for="pet_type" class="block text-sm font-medium text-neutral-200 mb-1.5">
                        Jenis Hewan
                    </label>
                    <input
                        id="pet_type"
                        type="text"
                        name="pet_type"
                        value="{{ old('pet_type', $booking->pet_type ?? '') }}"
                        placeholder="Contoh: Kucing / Anjing"
                        class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-neutral-400"
                    >
                </div>
            </div>

            <div>
                <label for="service_id" class="block text-sm font-medium text-neutral-200 mb-1.5">
                    Pilih Layanan / Kamar
                </label>
                <select
                    id="service_id"
                    name="service_id"
                    required
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-neutral-400"
                >
                    <option value="">-- Pilih layanan --</option>
                    @foreach ($availableServices as$service)
                        <option value="{{ $service->id }}" @selected((string) $selectedServiceId === (string)$service->id)>
                            {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="check_in_date" class="block text-sm font-medium text-neutral-200 mb-1.5">
                        Tanggal Check-in
                    </label>
                    <input
                        id="check_in_date"
                        type="date"
                        name="check_in_date"
                        value="{{ old('check_in_date', $booking->check_in_date ?? '') }}"
                        required
                        class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-neutral-400"
                    >
                </div>

                <div>
                    <label for="check_out_date" class="block text-sm font-medium text-neutral-200 mb-1.5">
                        Tanggal Check-out
                    </label>
                    <input
                        id="check_out_date"
                        type="date"
                        name="check_out_date"
                        value="{{ old('check_out_date', $booking->check_out_date ?? '') }}"
                        class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-neutral-400"
                    >
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-neutral-200 mb-1.5">
                    Catatan Khusus
                </label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    placeholder="Tuliskan catatan penting untuk perawat di pet hotel..."
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-neutral-400"
                >{{ old('notes', $booking->notes ?? '') }}</textarea>
            </div>

            <div class="pt-4 border-t border-neutral-800 flex items-center justify-end gap-3">
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                    <a href="{{ route('user.bookings.index') }}"
                       class="rounded-xl border border-neutral-700 bg-neutral-950 hover:bg-neutral-800 text-neutral-300 px-4 py-2.5 text-sm transition">
                        Batal
                    </a>
                @endif
                <button
                    type="submit"
                    class="rounded-xl bg-white hover:bg-neutral-200 text-neutral-950 px-5 py-2.5 text-sm font-semibold transition cursor-pointer"
                >
                    {{ $isEdit ? 'Simpan Perubahan' : 'Kirim Reservasi' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection