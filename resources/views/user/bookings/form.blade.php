@extends('layouts.app')

@php
    $isEdit = isset($booking);
@endphp

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $isEdit ? 'Edit Reservasi' : 'Buat Reservasi Pet Hotel' }}</h1>

    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('user.bookings.update', $booking) : route('user.bookings.store') }}"
        enctype="multipart/form-data"
        class="space-y-4 border rounded p-6 bg-white"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div>
            <label class="block font-medium mb-1">Layanan / Kamar</label>
            <select name="service_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Layanan / Kamar --</option>
                @foreach($services as $service)
                    <option
                        value="{{ $service->id }}"
                        @selected(old('service_id', $booking->service_id ?? '') == $service->id)
                    >
                        {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}/hari (Stok: {{ $service->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Nama Hewan Peliharaan</label>
            <input
                type="text"
                name="pet_name"
                value="{{ old('pet_name', $booking->pet_name ?? '') }}"
                class="w-full border rounded px-3 py-2"
                required
            >
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Tanggal Check-in</label>
                <input
                    type="date"
                    name="start_date"
                    value="{{ old('start_date', isset($booking) ? $booking->start_date->format('Y-m-d') : '') }}"
                    class="w-full border rounded px-3 py-2"
                    required
                >
            </div>
            <div>
                <label class="block font-medium mb-1">Tanggal Check-out</label>
                <input
                    type="date"
                    name="end_date"
                    value="{{ old('end_date', isset($booking) ? $booking->end_date->format('Y-m-d') : '') }}"
                    class="w-full border rounded px-3 py-2"
                    required
                >
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">Kartu Vaksin / Dokumen (JPG, PNG, PDF maks 2MB)</label>
            <input type="file" name="vaccine_card" accept=".jpg,.jpeg,.png,.pdf" class="w-full border rounded px-3 py-2">
            @if($isEdit && $booking->vaccine_card)
                <p class="text-sm text-gray-500 mt-1">
                    File saat ini: <a href="{{ asset('storage/' . $booking->vaccine_card) }}" target="_blank" class="underline">Lihat File</a>
                </p>
            @endif
        </div>

        <div>
            <label class="block font-medium mb-1">Catatan Kondisi Hewan</label>
            <textarea name="condition_notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('condition_notes', $booking->condition_notes ?? '') }}</textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('user.bookings.index') }}" class="px-4 py-2 border rounded">Kembali</a>
            <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded">
                {{ $isEdit ? 'Simpan Perubahan' : 'Kirim Reservasi' }}
            </button>
        </div>
    </form>
</div>
@endsection