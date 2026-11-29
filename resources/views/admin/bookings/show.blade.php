@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Detail Reservasi {{ $booking->booking_code ?? '#' . $booking->id }}</h1>
            <p class="text-muted mb-0">Informasi lengkap reservasi, pembaruan status, dan log aktivitas.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali ke Daftar
        </a>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Informasi Reservasi</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Pelanggan</dt>
                        <dd class="col-sm-8">{{ $booking->user->name ?? '-' }} ({{ $booking->user->email ?? '-' }})</dd>

                        <dt class="col-sm-4">Nama Hewan</dt>
                        <dd class="col-sm-8">{{ $booking->pet_name ?? '-' }}</dd>

                        <dt class="col-sm-4">Layanan</dt>
                        <dd class="col-sm-8">
                            {{ $booking->service->name ?? '-' }}
                            @if(!empty($booking->service->category->name))
                                <span class="badge bg-secondary ms-1">{{ $booking->service->category->name }}</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Tanggal Check-In</dt>
                        <dd class="col-sm-8">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</dd>

                        <dt class="col-sm-4">Tanggal Check-Out</dt>
                        <dd class="col-sm-8">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</dd>

                        <dt class="col-sm-4">Total Biaya</dt>
                        <dd class="col-sm-8 fw-bold">Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4">Status Saat Ini</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-primary">{{ str($booking->status)->replace('_', ' ')->title() }}</span>
                        </dd>

                        <dt class="col-sm-4">Catatan Pelanggan</dt>
                        <dd class="col-sm-8">{{ $booking->notes ?: '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">Riwayat Log Status</div>
                <div class="card-body">
                    @forelse ($booking->logs as $log)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">
                                    {{ $log->old_status ?? '-' }} &rarr; {{ $log->new_status }}
                                </span>
                                <small class="text-muted">{{ $log->created_at?->format('d M Y H:i') }}</small>
                            </div>
                            <div class="text-muted small">{{ $log->notes }}</div>
                            <div class="text-muted small">Oleh: {{ $log->user->name ?? 'Sistem' }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada log perubahan status.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Ubah Status Reservasi</div>
                <div class="card-body">
                    <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status Baru</label>
                            <select name="status" id="status" class="form-select" required>
                                @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Checked In', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $booking->status) === $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan Perubahan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="Contoh: Pembayaran terkonfirmasi, hewan sudah check-in...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white fw-semibold">Hapus Reservasi</div>
                <div class="card-body">
                    <p class="small text-muted">Tindakan ini akan menghapus data reservasi beserta riwayat log-nya secara permanen.</p>
                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Hapus Reservasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection