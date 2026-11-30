@extends('layouts.app')

@php($isEdit = $service->exists)

@section('title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
    <div class="container-fluid px-0">

        {{-- Judul Halaman --}}
        <div class="mb-4">
            <h1 class="h3 fw-bold text-dark mb-1">
                {{ $isEdit ? 'Edit Layanan' : 'Tambah Layanan' }}
            </h1>
            <p class="text-secondary mb-0">
                {{ $isEdit ? 'Ubah informasi dan stok kapasitas layanan PetCare.' : 'Masukkan informasi layanan baru.' }}
            </p>
        </div>

        {{-- Form Layanan --}}
        <div class="card border-0 shadow-sm" style="max-width: 700px;">
            <div class="card-body p-4">

                <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
                      method="POST">

                    @csrf

                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label for="pet_category_id" class="form-label fw-semibold">
                            Kategori Hewan
                        </label>

                        <select id="pet_category_id" name="pet_category_id"
                                class="form-select @error('pet_category_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('pet_category_id', $service->pet_category_id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('pet_category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Layanan --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Nama Layanan
                        </label>

                        <input type="text" id="name" name="name"
                               value="{{ old('name', $service->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tipe Layanan --}}
                    <div class="mb-3">
                        <label for="type" class="form-label fw-semibold">
                            Tipe Layanan
                        </label>

                        <select id="type" name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>
                            <option value="">Pilih tipe layanan</option>
                            <option value="hotel" @selected(old('type', $service->type) === 'hotel')>
                                Pet Hotel (Tarif per Hari)
                            </option>
                            <option value="grooming" @selected(old('type', $service->type) === 'grooming')>
                                Grooming (Paket)
                            </option>
                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga & Stok Kapasitas Harian --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label fw-semibold">
                                Harga (Rp)
                            </label>

                            <input type="number" id="price" name="price"
                                   min="0" step="1"
                                   value="{{ old('price', $service->price) }}"
                                   class="form-control @error('price') is-invalid @enderror"
                                   required>

                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="daily_capacity" class="form-label fw-semibold">
                                Stok Kapasitas Harian (Kandang/Slot)
                            </label>

                            <input type="number" id="daily_capacity" name="daily_capacity"
                                   min="0" step="1"
                                   value="{{ old('daily_capacity', $service->daily_capacity ?? 5) }}"
                                   class="form-control @error('daily_capacity') is-invalid @enderror"
                                   required>

                            @error('daily_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            Deskripsi
                        </label>

                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" id="is_active" name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('is_active', $service->is_active))>

                            <label for="is_active" class="form-check-label">
                                Layanan aktif (tampil ke user)
                            </label>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            Simpan
                        </button>

                        <a href="{{ route('admin.services.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
