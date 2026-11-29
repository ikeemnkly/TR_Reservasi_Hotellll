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

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="pet_name" class="form-label fw-medium">Nama Hewan</label>
                                <input id="pet_name" type="text" name="pet_name"
                                       value="{{ old('pet_name', $booking->pet_name ?? '') }}"
                                       placeholder="Contoh: Mimi" required class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="pet_type" class="form-label fw-medium">Jenis Hewan</label>
                                <input id="pet_type" type="text" name="pet_type"
                                       value="{{ old('pet_type', $booking->pet_type ?? '') }}"
                                       placeholder="Contoh: Kucing / Anjing" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="service_id" class="form-label fw-medium">Layanan</label>
                            <select id="service_id" name="service_id" required class="form-select">
                                <option value="">-- Pilih layanan --</option>
                                @foreach ($availableServices as $service)
                                    <option value="{{ $service->id }}" @selected((string) $selectedServiceId === (string) $service->id)>
                                        {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="check_in_date" class="form-label fw-medium">Tanggal Check-in</label>
                                <input id="check_in_date" type="date" name="check_in_date"
                                       value="{{ old('check_in_date', $booking->check_in_date ?? '') }}"
                                       required class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="check_out_date" class="form-label fw-medium">Tanggal Check-out</label>
                                <input id="check_out_date" type="date" name="check_out_date"
                                       value="{{ old('check_out_date', $booking->check_out_date ?? '') }}"
                                       class="form-control">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-medium">Catatan Tambahan</label>
                            <textarea id="notes" name="notes" rows="3"
                                      placeholder="Catatan alergi, pakan khusus, atau kebutuhan lain..."
                                      class="form-control">{{ old('notes', $booking->notes ?? '') }}</textarea>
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
@endsection