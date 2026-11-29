
@extends('layouts.app')

@php($isEdit = $category->exists)

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="container-fluid px-0">

        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                {{-- Header halaman --}}
                <div class="mb-4">
                    <a href="{{ route('admin.categories.index') }}"
                       class="text-decoration-none text-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Kategori
                    </a>

                    <h1 class="h3 fw-bold text-dark mt-3 mb-2">
                        {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </h1>

                    <p class="text-secondary mb-0">
                        {{ $isEdit
                            ? 'Ubah informasi kategori sesuai kebutuhan.'
                            : 'Masukkan informasi untuk menambahkan kategori hewan baru.' }}
                    </p>
                </div>

                {{-- Form --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h5 class="fw-semibold mb-1">Informasi Kategori</h5>
                        <small class="text-secondary">
                            Lengkapi formulir berikut dengan benar.
                        </small>
                    </div>

                    <div class="card-body p-4">

                        <form action="{{ $isEdit
                            ? route('admin.categories.update', $category)
                            : route('admin.categories.store') }}"
                              method="POST">

                            @csrf

                            @if ($isEdit)
                                @method('PUT')
                            @endif

                            {{-- Nama kategori --}}
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold">
                                    Nama Kategori <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $category->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Contoh: Kucing"
                                    required
                                >

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">
                                    Deskripsi
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Masukkan deskripsi singkat kategori..."
                                >{{ old('description', $category->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="form-text">
                                    Deskripsi tidak wajib diisi.
                                </div>
                            </div>

                            {{-- Tombol --}}
                            <div class="border-top pt-4 d-flex flex-column flex-sm-row justify-content-end gap-2">
                                <a href="{{ route('admin.categories.index') }}"
                                   class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>
                                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
