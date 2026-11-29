@extends('layouts.app')

@php($isEdit = $service->exists)

@section('title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">{{ $isEdit ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>

    <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="POST" class="max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="category_id" class="mb-1 block text-sm font-medium">Kategori</label>
            <select id="category_id" name="category_id" required
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $service->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Nama Layanan</label>
            <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required
                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description', $service->description) }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="price" class="mb-1 block text-sm font-medium">Harga (Rp)</label>
            <input type="number" id="price" name="price" min="0" step="1" value="{{ old('price', $service->price) }}" required
                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            @error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))
                   class="rounded border-slate-300">
            Layanan aktif (tampil ke user)
        </label>

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.services.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection