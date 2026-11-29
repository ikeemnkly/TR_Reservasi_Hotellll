@extends('layouts.app')

@php($isEdit = $category->exists)

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">{{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

    <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          method="POST" class="max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection