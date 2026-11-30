@extends('layouts.app')

@php
    $isEdit = isset($booking) && $booking;
    $availableServices = $services ?? collect();
    $selectedServiceId = old('service_id', $booking->service_id ?? request('service_id'));
@endphp

@section('title', $isEdit ? 'Edit Reservasi' : 'Buat Reservasi')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h1 class="h3 fw-bold text-dark mb-1">
                    {{ $isEdit ? 'Edit Reservasi' : 'Buat Reservasi' }}
                </h1>
                <p class="text-muted mb-0">
                    Lengkapi data hewan peliharaan dan jadwal reservasi yang diinginkan.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <div class="fw-semibold mb-1">Periksa kembali isian berikut:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST"
                          action="{{ $isEdit ? route('user.bookings.update', $booking) : route('user.bookings.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        @if ($isEdit)
                            @method('PUT')
                        @endif

                        {{-- Nama Hewan --}}
                        <div class="mb-3">
                            <label for="pet_name" class="form-label fw-medium">Nama Hewan</label>
                            <input id="pet_name" type="text" name="pet_name"
                                   value="{{ old('pet_name', $booking->pet_name ?? '') }}"
                                   placeholder="Contoh: Mimi" required class="form-control">
                        </div>

                        {{-- Layanan --}}
                        <div class="mb-3">
                            <label for="service_id" class="form-label fw-medium">Layanan</label>
                            <select id="service_id" name="service_id" required class="form-select">
                                <option value="">-- Pilih layanan --</option>
                                @foreach ($availableServices as $service)
                                    <option value="{{ $service->id }}"
                                            data-price="{{ $service->price }}"
                                            data-type="{{ $service->type }}"
                                            @selected((string) $selectedServiceId === (string) $service->id)>
                                        {{ $service->name }} ({{ ucfirst($service->type) }}) — Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tanggal Check-in & Check-out --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label fw-medium">Tanggal Check-in</label>
                                <input id="start_date" type="date" name="start_date"
                                       value="{{ old('start_date', isset($booking->start_date) ? \Carbon\Carbon::parse($booking->start_date)->format('Y-m-d') : '') }}"
                                       required class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="end_date" class="form-label fw-medium">Tanggal Check-out</label>
                                <input id="end_date" type="date" name="end_date"
                                       value="{{ old('end_date', isset($booking->end_date) ? \Carbon\Carbon::parse($booking->end_date)->format('Y-m-d') : '') }}"
                                       required class="form-control">
                            </div>
                        </div>

                        {{-- Estimasi Total Biaya Otomatis --}}
                        <div class="alert alert-light border mb-3 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Estimasi Total Biaya:</span>
                            <span id="estimated_total" class="fw-bold text-dark fs-5">Rp 0</span>
                        </div>

                        {{-- Kartu Vaksin --}}
                        <div class="mb-3">
                            <label for="vaccine_card" class="form-label fw-medium">Foto / Kartu Vaksin Hewan</label>
                            <input id="vaccine_card" type="file" name="vaccine_card"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="form-control">
                            <div class="form-text">Format: JPG, PNG, atau PDF (Maks. 2MB).</div>

                            @if ($isEdit && !empty($booking->vaccine_card))
                                <div class="mt-2 small">
                                    File saat ini:
                                    <a href="{{ asset('storage/' . $booking->vaccine_card) }}" target="_blank" class="text-decoration-underline">
                                        Lihat Kartu Vaksin
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Catatan Kondisi Hewan --}}
                        <div class="mb-4">
                            <label for="condition_notes" class="form-label fw-medium">Catatan Kondisi Hewan</label>
                            <textarea id="condition_notes" name="condition_notes" rows="3"
                                      placeholder="Catatan alergi, riwayat kesehatan, pakan khusus, atau kebutuhan lain..."
                                      class="form-control">{{ old('condition_notes', $booking->condition_notes ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                                <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-secondary px-3">
                                    Kembali
                                </a>
                            @endif
                            <button type="submit" class="btn btn-dark px-4">
                                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Reservasi' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Hitung Estimasi Biaya Otomatis --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('service_id');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const totalDisplay = document.getElementById('estimated_total');

    function calculateTotal() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            totalDisplay.textContent = 'Rp 0';
            return;
        }

        const price = parseFloat(selectedOption.dataset.price || 0);
        const type = selectedOption.dataset.type || 'hotel';

        if (type === 'grooming') {
            totalDisplay.textContent = 'Rp ' + price.toLocaleString('id-ID') + ' (Paket Grooming)';
            return;
        }

        if (startInput.value && endInput.value) {
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            const diffTime = end - start;
            const diffDays = Math.max(1, Math.ceil(diffTime / (1000 * 60 * 60 * 24)));
            const total = diffDays * price;
            totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID') + ' (' + diffDays + ' hari)';
        } else {
            totalDisplay.textContent = 'Rp ' + price.toLocaleString('id-ID') + ' / hari';
        }
    }

    serviceSelect.addEventListener('change', calculateTotal);
    startInput.addEventListener('change', calculateTotal);
    endInput.addEventListener('change', calculateTotal);
    calculateTotal();
});
</script>
@endsection
