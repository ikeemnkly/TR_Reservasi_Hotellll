@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Riwayat Reservasi Saya</h1>
        <a href="{{ route('user.bookings.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded">
            + Reservasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('user.bookings.index') }}" class="flex flex-wrap gap-3">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama anabul atau layanan..."
            class="border rounded px-3 py-2"
        >
        <select name="status" class="border rounded px-3 py-2">
            <option value="">Semua Status</option>
            @foreach(\App\Models\Booking::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filter</button>
    </form>

    <div class="overflow-x-auto border rounded bg-white">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3">Anabul</th>
                    <th class="p-3">Layanan/Kamar</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Durasi</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-b">
                        <td class="p-3">{{ $booking->pet_name }}</td>
                        <td class="p-3">{{ $booking->service->name ?? '-' }}</td>
                        <td class="p-3">{{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $booking->days }} hari</td>
                        <td class="p-3">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="p-3 uppercase text-xs font-semibold">{{ $booking->status }}</td>
                        <td class="p-3 flex items-center gap-2">
                            <a href="{{ route('user.bookings.show', $booking) }}" class="text-sky-600 underline">Detail</a>
                            @if($booking->status === 'pending')
                                <a href="{{ route('user.bookings.edit', $booking) }}" class="text-amber-600 underline">Edit</a>
                                <form
                                    method="POST"
                                    action="{{ route('user.bookings.cancel', $booking) }}"
                                    onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-red-600 underline">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">Tidak ada reservasi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection