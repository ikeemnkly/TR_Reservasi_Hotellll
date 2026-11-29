
@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <div class="container-fluid px-0">

        {{-- Judul Halaman --}}
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">Layanan</h1>
                <p class="text-secondary mb-0">
                    Kelola daftar layanan PetCare.
                </p>
            </div>

            <a href="{{ route('admin.services.create') }}"
               class="btn btn-primary px-3">
                Tambah Layanan
            </a>
        </div>

        {{-- Pencarian dan Filter --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.services.index') }}">
                    <div class="row g-2 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Cari Layanan</label>
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                class="form-control"
                                placeholder="Cari nama layanan..."
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category" class="form-select">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected((int) request('category') === $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>

                            <a href="{{ route('admin.services.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Layanan --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3">No.</th>
                                <th class="py-3">Nama Layanan</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3">Harga</th>
                                <th class="py-3">Status</th>
                                <th class="pe-4 py-3 text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($services as $service)
                                <tr>
                                    <td class="ps-4 text-secondary">
                                        {{ $services->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $service->name }}
                                    </td>

                                    <td>
                                        {{ $service->category->name ?? '-' }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($service->is_active)
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="pe-4">
                                        <div class="d-flex justify-content-end gap-3">
                                            <a href="{{ route('admin.services.edit', $service) }}"
                                               class="text-primary text-decoration-none">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.services.destroy', $service) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus layanan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-link text-danger text-decoration-none p-0">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-secondary">
                                        Belum ada layanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $services->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
