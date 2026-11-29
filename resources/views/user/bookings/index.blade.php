@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
@php
    $items = $bookings ?? collect();
@endphp

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Reservasi Saya</h1>
            <p class="text-muted mb-0">Daftar reservasi penitipan dan perawatan hewan yang telah kamu ajukan.</p>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('user.bookings.create'))
            <a href="{{ route('user.bookings.create') }}" class="btn btn-dark px-3 py-2">
                + Buat Reservasi
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold text-dark mb-0">Riwayat Booking</h2>
                <small class="text-muted">Pantau status dan jadwal reservasi peliharaanmu.</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">No.</th>
                        <th>Hewan</th>
                        <th>Layanan</th>
                        <th>Jadwal</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $index => $booking)
                        @php
                            $status = strtolower((string) ($booking->status ?? 'pending'));
                            $checkIn = $booking->check_in_date ?? ($booking->start_date ?? '-');
                            $checkOut = $booking->check_out_date ?? ($booking->end_date ?? null);
                            $total = (float) ($booking->total_price ?? ($booking->price ?? 0));
                            $rowNumber = method_exists($items, 'firstItem') ? $items->firstItem() + $index : $loop->iteration;
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $rowNumber }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $booking->pet_name ?? ($booking->animal_name ?? 'Hewan') }}</div>
                                @if (!empty($booking->pet_type))
                                    <div class="small text-muted">{{ $booking->pet_type }}</div>
                                @endif
                            </td>
                            <td class="text-dark">{{ $booking->service->name ?? ($booking->service_name ?? 'Layanan') }}</td>
                            <td class="text-muted small">
                                {{ $checkIn }}
                                @if (!empty($checkOut))
                                    <span>s/d</span> {{ $checkOut }}
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</td>
                            <td>
                                @if (in_array($status, ['approved', 'confirmed', 'active', 'checked_in', 'completed', 'done']))
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                @elseif (in_array($status, ['cancelled', 'canceled', 'rejected']))
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                        {{ ucfirst($status) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.show'))
                                        <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-sm btn-outline-secondary">
                                            Detail
                                        </a>
                                    @endif

                                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.edit'))
                                        <a href="{{ route('user.bookings.edit', $booking) }}" class="btn btn-sm btn-outline-dark">
                                            Edit
                                        </a>
                                    @endif

                                    @if (\Illuminate\Support\Facades\Route::has('user.bookings.destroy'))
                                        <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}"
                                              onsubmit="return confirm('Yakin ingin membatalkan atau menghapus reservasi ini?');"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Batal
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada data reservasi yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($items, 'links'))
            <div class="card-footer bg-white border-top py-3">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
@endsection