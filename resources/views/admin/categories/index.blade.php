@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-indigo-600">
                    Pengelolaan Data
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Kategori</h1>
                <p class="mt-2 text-sm text-slate-500">
                    Kelola daftar kategori yang digunakan untuk mengelompokkan layanan hotel.
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20">
                <span class="text-lg leading-none" aria-hidden="true">+</span>
                Tambah Kategori
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-800">Daftar Kategori</h2>
                    <p class="mt-1 text-sm text-slate-500">Informasi kategori yang telah ditambahkan.</p>
                </div>
                <span class="text-sm text-slate-500">
                    Total: <span class="font-semibold text-slate-700">{{ $categories->total() }}</span> kategori
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Jumlah Layanan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800">{{ $category->name }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                        {{ $category->services_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="inline-flex items-center rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <p class="font-semibold text-slate-700">Belum ada kategori</p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Tambahkan kategori pertama untuk mulai mengelola layanan.
                                    </p>
                                    <a href="{{ route('admin.categories.create') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                        Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
