@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Dashboard</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Total Kategori', $totalCategories],
            ['Total Layanan', $totalServices],
            ['Layanan Aktif', $activeServices],
            ['Layanan Nonaktif', $inactiveServices],
        ] as [$label, $value])
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-3xl font-semibold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-lg border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="font-medium">Layanan Terbaru</h2>
            <a href="{{ route('admin.services.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestServices as $service)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-2">{{ $service->name }}</td>
                        <td class="px-4 py-2">{{ $service->category->name }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection