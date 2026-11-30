@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Detail Reservasi #{{ $booking->id }}</h1>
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
                        <dd class="col-sm-8">{{ $booking->start_date ? \Carbon\Carbon::parse($booking->start_date)->format('d M Y') : '-' }}</dd>

                        <dt class="col-sm-4">Tanggal Check-Out</dt>
                        <dd class="col-sm-8">{{ $booking->end_date ? \Carbon\Carbon::parse($booking->end_date)->format('d M Y') : '-' }}</dd>

                        <dt class="col-sm-4">Durasi</dt>
                        <dd class="col-sm-8">{{ $booking->days ?? 1 }} hari</dd>

                        <dt class="col-sm-4">Total Biaya</dt>
                        <dd class="col-sm-8 fw-bold">Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4">Status Saat Ini</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-primary">{{ str($booking->status)->replace('_', ' ')->title() }}</span>
                        </dd>

                        <dt class="col-sm-4">Kartu Vaksin</dt>
                        <dd class="col-sm-8">
                            @if ($booking->vaccine_card)
                                <a href="{{ asset('storage/' . $booking->vaccine_card) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Lihat Foto / Kartu Vaksin
                                </a>
                            @else
                                <span class="text-muted">Tidak dilampirkan</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Catatan Kondisi Hewan</dt>
                        <dd class="col-sm-8">{{ $booking->condition_notes ?: '-' }}</dd>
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
                                    Status: {{ str($log->status)->replace('_', ' ')->title() }}
                                </span>
                                <small class="text-muted">{{ $log->created_at?->format('d M Y H:i') }}</small>
                            </div>
                            <div class="text-muted small">{{ $log->note }}</div>
                            <div class="text-muted small">Oleh: {{ $log->changer->name ?? $log->user->name ?? 'Admin / Sistem' }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada log perubahan status.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Ubah Status & Kondisi Hewan</div>
                <div class="card-body">
                    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status Baru</label>
                            <select name="status" id="status" class="form-select" required>
                                @foreach ([
                                    'pending' => 'Pending (Menunggu)',
                                    'approved' => 'Approved (Disetujui)',
                                    'rejected' => 'Rejected (Ditolak)',
                                    'completed' => 'Completed (Selesai)',
                                    'cancelled' => 'Cancelled (Dibatalkan)',
                                ] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $booking->status) === $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="condition_notes" class="form-label">Catatan Kondisi Hewan & Perubahan</label>
                            <textarea name="condition_notes" id="condition_notes" rows="3" class="form-control" placeholder="Contoh: Hewan sehat, nafsu makan baik, sudah grooming...">{{ old('condition_notes', $booking->condition_notes) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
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
