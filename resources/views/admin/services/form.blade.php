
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
                {{ $isEdit ? 'Ubah informasi layanan PetCare.' : 'Masukkan informasi layanan baru.' }}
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
                        <label for="category_id" class="form-label fw-semibold">
                            Kategori
                        </label>

                        <select id="category_id" name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('category_id', $service->category_id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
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

                    {{-- Harga --}}
                    <div class="mb-3">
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
