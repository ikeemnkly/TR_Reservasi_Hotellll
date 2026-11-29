
@extends('layouts.app')

@section('title', 'Kategori Hewan')

@section('content')
    <div class="container-fluid px-0">

        {{-- Header halaman --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold text-dark mb-2">Kategori Hewan</h1>
                <p class="text-secondary mb-0">
                    Kelola kategori hewan untuk layanan PetCare.
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary px-4 py-2">
                <i class="bi bi-plus-circle me-2"></i>Tambah Kategori
            </a>
        </div>

        {{-- Informasi total --}}
        <div class="row mb-4">
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-tags text-primary fs-4"></i>
                        </div>
                        <div>
                            <p class="text-secondary small mb-1">Total Kategori</p>
                            <h4 class="fw-bold mb-0">{{ $categories->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel kategori --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 px-4 py-3">
                <h5 class="fw-semibold mb-1">Daftar Kategori</h5>
                <small class="text-secondary">
                    Daftar kategori hewan yang telah terdaftar.
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">No.</th>
                            <th class="py-3">Nama Kategori</th>
                            <th class="py-3">Slug</th>
                            <th class="py-3 text-center">Jumlah Layanan</th>
                            <th class="pe-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="ps-4 text-secondary">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold text-dark">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-secondary">
                                        {{ $category->slug }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
                                        {{ $category->services_count }} layanan
                                    </span>
                                </td>

                                <td class="pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-folder2-open text-secondary display-5"></i>
                                    <h6 class="fw-semibold mt-3">Belum Ada Kategori</h6>
                                    <p class="text-secondary small mb-3">
                                        Belum ada kategori hewan yang ditambahkan.
                                    </p>
                                    <a href="{{ route('admin.categories.create') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($categories->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
@endsection
