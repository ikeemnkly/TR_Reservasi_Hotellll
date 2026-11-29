@extends('layouts.app')
@section('title', 'Katalog Layanan')

@section('content')
<h3 class="mb-3">Katalog Layanan</h3>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari layanan...">
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua hewan</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select> 
    </div>
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="">Hotel &amp; Grooming</option>
            @foreach (\App\Models\Service::TYPES as $k => $v)
                <option value="{{ $k }}" @selected(request('type') == $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Filter</button>
        <a href="{{ route('user.services.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row g-3">
    @forelse ($services as $s)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if ($s->image)
                    <img src="{{ Storage::url($s->image) }}" class="card-img-top" alt="{{ $s->name }}" style="height:180px;object-fit:cover">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary" style="height:180px">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
                <div class="card-body">
                    <span class="badge bg-info text-dark mb-1">{{ $s->category->name }}</span>
                    <span class="badge bg-secondary mb-1">{{ $s->type }}</span>
                    <h5 class="card-title">{{ $s->name }}</h5>
                    <p class="card-text small text-muted">{{ $s->description }}</p>
                    <div class="fw-bold">Rp {{ number_format($s->price, 0, ',', '.') }}{{ $s->isHotel() ? ' / hari' : ' / paket' }}</div>
                    <div class="small {{ $s->remaining_today > 0 ? 'text-success' : 'text-danger' }}">
                        Sisa kapasitas hari ini: {{ $s->remaining_today }} / {{ $s->daily_capacity }}
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('user.bookings.create', ['service' => $s->id]) }}" class="btn btn-primary w-100">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Tidak ada layanan yang cocok.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
