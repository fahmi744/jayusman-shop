@extends('layouts.app')

@section('title', 'Manajemen Cabang')

@section('content')

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-slate-100 gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                Daftar Cabang Toko
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Kelola seluruh data lokasi cabang operasional Jayusman Shop.
            </p>
        </div>

        <a href="{{ route('branches.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Cabang
        </a>
    </div>

    <!-- Table Section -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">Kode</th>
                    <th class="py-3 px-4">Nama Cabang</th>
                    <th class="py-3 px-4">Kota</th>
                    <th class="py-3 px-4">Alamat</th>
                    <th class="py-3 px-4">Telepon</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($branches as $branch)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 font-semibold text-slate-900">
                            {{ $branch->code }}
                        </td>
                        <td class="py-4 px-4 font-medium">
                            {{ $branch->name }}
                        </td>
                        <td class="py-4 px-4 text-slate-500">
                            {{ $branch->city }}
                        </td>
                        <td class="py-4 px-4 max-w-xs truncate text-slate-500" title="{{ $branch->address }}">
                            {{ $branch->address }}
                        </td>
                        <td class="py-4 px-4 text-slate-500">
                            {{ $branch->phone ?? '-' }}
                        </td>
                        <td class="py-4 px-4">
                            @if($branch->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <!-- Tombol Edit -->
                                <a href="{{ route('branches.edit', $branch->id) }}"
                                   class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                   title="Edit Cabang">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('branches.destroy', $branch->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus cabang ini?')"
                                            class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus Cabang">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="store" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada data cabang</p>
                            <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan cabang baru untuk memulai operasional.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection