@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Detail Reservasi</h1>
        <a href="{{ route('user.bookings.index') }}" class="px-4 py-2 border rounded">Kembali</a>
    </div>

    <div class="border rounded p-6 bg-white space-y-3">
        <div><strong>Nama Anabul:</strong> {{ $booking->pet_name }}</div>
        <div><strong>Layanan / Kamar:</strong> {{ $booking->service->name ?? '-' }}</div>
        <div><strong>Kategori:</strong> {{ $booking->service->category->name ?? '-' }}</div>
        <div><strong>Tanggal:</strong> {{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }} ({{ $booking->days }} hari)</div>
        <div><strong>Total Biaya:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
        <div><strong>Status:</strong> <span class="uppercase font-semibold">{{ $booking->status }}</span></div>
        <div><strong>Catatan Kondisi:</strong> {{ $booking->condition_notes ?: '-' }}</div>
        @if($booking->admin_notes)
            <div><strong>Catatan Admin:</strong> {{ $booking->admin_notes }}</div>
        @endif
        @if($booking->vaccine_card)
            <div>
                <strong>Kartu Vaksin:</strong>
                <a href="{{ asset('storage/' . $booking->vaccine_card) }}" target="_blank" class="text-sky-600 underline">
                    Buka File
                </a>
            </div>
        @endif
    </div>
</div>
@endsection