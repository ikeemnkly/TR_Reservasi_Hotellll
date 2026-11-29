@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Layanan</h1>
        <a href="{{ route('admin.services.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Tambah Layanan</a>
    </div>

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama layanan..."
               class="rounded-md border border-slate-300 px-3 py-2 text-sm">
        <select name="category" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) request('category') === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm text-white">Filter</button>
        @if (request()->hasAny(['q', 'category']))
            <a href="{{ route('admin.services.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:underline">Reset</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-2 font-medium">{{ $service->name }}</td>
                        <td class="px-4 py-2">{{ $service->category->name }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                      onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $services->links() }}</div>
@endsection