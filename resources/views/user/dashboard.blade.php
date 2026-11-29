@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Dashboard User</h1>
        <a href="{{ route('user.bookings.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded">
            + Buat Reservasi
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="p-4 border rounded bg-white">
            <div class="text-sm text-gray-500">Total Reservasi</div>
            <div class="text-2xl font-bold">{{ $totalBookings }}</div>
        </div>
        <div class="p-4 border rounded bg-white">
            <div class="text-sm text-gray-500">Pending</div>
            <div class="text-2xl font-bold">{{ $pendingBookings }}</div>
        </div>
        <div class="p-4 border rounded bg-white">
            <div class="text-sm text-gray-500">Approved / Completed</div>
            <div class="text-2xl font-bold">{{ $approvedBookings + $completedBookings }}</div>
        </div>
        <div class="p-4 border rounded bg-white">
            <div class="text-sm text-gray-500">Total Biaya Aktif/Selesai</div>
            <div class="text-2xl font-bold">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="border rounded bg-white p-4">
        <h2 class="font-semibold mb-3">Pengajuan Terbaru</h2>
        <div class="divide-y">
            @forelse($latestBookings as $item)
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <div class="font-medium">{{ $item->pet_name }} — {{ $item->service->name ?? '-' }}</div>
                        <div class="text-sm text-gray-500">
                            {{ $item->start_date->format('d M Y') }} s/d {{ $item->end_date->format('d M Y') }} ({{ $item->days }} hari)
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs rounded bg-gray-100 uppercase">{{ $item->status }}</span>
                        <div class="text-sm font-semibold mt-1">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 py-4">Belum ada data reservasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection