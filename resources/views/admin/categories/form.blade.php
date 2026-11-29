@extends('layouts.app')

@php($isEdit = $category->exists)

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <a href="{{ route('admin.categories.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
                <span aria-hidden="true">&larr;</span>
                Kembali ke Kategori
            </a>

            <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-indigo-600">
                Pengelolaan Kategori
            </p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}
            </h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                {{ $isEdit
                    ? 'Perbarui informasi kategori melalui formulir berikut.'
                    : 'Isi informasi di bawah ini untuk menambahkan kategori baru.' }}
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="text-base font-semibold text-slate-800">Informasi Kategori</h2>
                <p class="mt-1 text-sm text-slate-500">Lengkapi nama dan deskripsi kategori.</p>
            </div>

            <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                  method="POST" class="space-y-6 px-6 py-6 sm:px-8">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Contoh: Kamar dan Akomodasi"
                        required
                        class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 @error('name') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror"
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                        Deskripsi
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Tuliskan penjelasan singkat mengenai kategori ini..."
                        class="block w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm leading-6 text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 @error('description') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror"
                    >{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-slate-400">Deskripsi bersifat opsional.</p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.categories.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
