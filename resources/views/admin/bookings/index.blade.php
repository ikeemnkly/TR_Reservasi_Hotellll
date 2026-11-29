@extends('layouts.app')

@section('title', 'Kelola Reservasi')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Daftar Reservasi Pet Hotel</h1>
            <p class="text-muted mb-0">Kelola status check-in, konfirmasi, dan riwayat reservasi pelanggan.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label">Cari Kode / Hewan / Pelanggan</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Contoh: BK-001, Mochi, Budi..."
                    >
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Checked In', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Hewan & Layanan</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        @php
                            $badgeClass = match($booking->status) {
                                'confirmed' => 'bg-primary',
                                'checked_in' => 'bg-info text-dark',
                                'completed' => 'bg-success',
                                'cancelled' => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code ?? '#' . $booking->id }}</td>
                            <td>
                                <div>{{ $booking->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $booking->user->email ?? '' }}</small>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $booking->pet_name ?? '-' }}</div>
                                <small class="text-muted">
                                    {{ $booking->service->name ?? '-' }}
                                    @if(!empty($booking->service->category->name))
                                        ({{ $booking->service->category->name }})
                                    @endif
                                </small>
                            </td>
                            <td>
                                <div>Masuk: {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</div>
                                <small class="text-muted">Keluar: {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</small>
                            </td>
                            <td>Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ str($booking->status)->replace('_', ' ')->title() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data reservasi yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="card-footer bg-white">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection