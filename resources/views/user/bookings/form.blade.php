@extends('layouts.app')

@php
    $isEdit = isset($booking) && $booking;
    $availableServices = $services ?? collect();
    $selectedServiceId = old('service_id', $booking->service_id ?? request('service_id'));
@endphp

@section('title', $isEdit ? 'Edit Reservasi' : 'Buat Reservasi')

@section('content')
<style>
    .dark-form-wrap {
        background: #0d0f12;
        color: #f3f4f6;
        min-height: 78vh;
        padding: 32px 24px;
        border-radius: 18px;
    }
    .dark-form-box {
        max-width: 760px;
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
    .dark-panel {
        background: #15181e;
        border: 1px solid #262b35;
        border-radius: 16px;
        padding: 26px;
    }
    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 18px;
    }
    .form-field {
        margin-bottom: 18px;
    }
    .form-grid-2 .form-field {
        margin-bottom: 0;
    }
    .dark-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: 7px;
    }
    .dark-input,
    .dark-select,
    .dark-textarea {
        width: 100%;
        box-sizing: border-box;
        background: #0d0f12;
        color: #ffffff;
        border: 1px solid #2d3340;
        border-radius: 11px;
        padding: 11px 14px;
        font-size: 14px;
    }
    .dark-input:focus,
    .dark-select:focus,
    .dark-textarea:focus {
        outline: none;
        border-color: #9ca3af;
    }
    .dark-error {
        background: #2c1417;
        border: 1px solid #63252c;
        color: #fecaca;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #242933;
        margin-top: 20px;
    }
    .btn-cancel-dark {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 11px;
        background: #0d0f12;
        color: #d1d5db;
        border: 1px solid #2e3440;
        text-decoration: none;
        font-size: 14px;
    }
    .btn-submit-light {
        padding: 10px 20px;
        border-radius: 11px;
        background: #ffffff;
        color: #111317;
        border: none;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
    }
    .btn-submit-light:hover {
        background: #e5e7eb;
    }
</style>

<div class="dark-form-wrap">
    <div class="dark-form-box">
        <span class="dark-badge">Formulir Penitipan &amp; Layanan</span>
        <h1 class="dark-title">{{ $isEdit ? 'Edit Reservasi Pet Hotel' : 'Buat Reservasi Pet Hotel' }}</h1>
        <p class="dark-subtitle">Lengkapi informasi hewan peliharaan serta jadwal check-in dan check-out.</p>

        @if ($errors->any())
            <div class="dark-error">
                <strong>Periksa kembali isian berikut:</strong>
                <ul style="margin: 8px 0 0 18px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('user.bookings.update', $booking) : route('user.bookings.store') }}"
              enctype="multipart/form-data"
              class="dark-panel">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="form-grid-2">
                <div class="form-field">
                    <label for="pet_name" class="dark-label">Nama Hewan Peliharaan</label>
                    <input id="pet_name" type="text" name="pet_name"
                           value="{{ old('pet_name', $booking->pet_name ?? '') }}"
                           placeholder="Contoh: Mimi" required class="dark-input">
                </div>

                <div class="form-field">
                    <label for="pet_type" class="dark-label">Jenis Hewan</label>
                    <input id="pet_type" type="text" name="pet_type"
                           value="{{ old('pet_type', $booking->pet_type ?? '') }}"
                           placeholder="Contoh: Kucing / Anjing" class="dark-input">
                </div>
            </div>

            <div class="form-field">
                <label for="service_id" class="dark-label">Pilih Layanan / Kamar</label>
                <select id="service_id" name="service_id" required class="dark-select">
                    <option value="">-- Pilih layanan --</option>
                    @foreach ($availableServices as $service)
                        <option value="{{ $service->id }}" @selected((string) $selectedServiceId === (string) $service->id)>
                            {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid-2">
                <div class="form-field">
                    <label for="check_in_date" class="dark-label">Tanggal Check-in</label>
                    <input id="check_in_date" type="date" name="check_in_date"
                           value="{{ old('check_in_date', $booking->check_in_date ?? '') }}"
                           required class="dark-input">
                </div>

                <div class="form-field">
                    <label for="check_out_date" class="dark-label">Tanggal Check-out</label>
                    <input id="check_out_date" type="date" name="check_out_date"
                           value="{{ old('check_out_date', $booking->check_out_date ?? '') }}"
                           class="dark-input">
                </div>
            </div>

            <div class="form-field">
                <label for="notes" class="dark-label">Catatan Khusus</label>
                <textarea id="notes" name="notes" rows="3"
                          placeholder="Tuliskan catatan penting untuk perawat di pet hotel..."
                          class="dark-textarea">{{ old('notes', $booking->notes ?? '') }}</textarea>
            </div>

            <div class="form-actions">
                @if (\Illuminate\Support\Facades\Route::has('user.bookings.index'))
                    <a href="{{ route('user.bookings.index') }}" class="btn-cancel-dark">Batal</a>
                @endif
                <button type="submit" class="btn-submit-light">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Kirim Reservasi' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection