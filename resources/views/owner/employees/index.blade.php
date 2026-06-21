@extends('layouts.app')

@section('title', 'Manajemen Karyawan')

@section('content')

@if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-6 shadow-sm">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0"></i>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-slate-100 gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                Daftar Hak Akses Karyawan
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Kelola data akun, penempatan cabang, dan peran (*role*) kerja staf toko.
            </p>
        </div>

        <a href="{{ route('employees.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Karyawan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">Nama Anggota</th>
                    <th class="py-3 px-4">Kontak Email</th>
                    <th class="py-3 px-4">Hak Akses / Role</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($employees as $employee)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/60 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($employee->name, 0, 2)) }}
                                </div>
                                <div class="font-semibold text-slate-900">
                                    {{ $employee->name }}
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $employee->email }}
                        </td>

                        <td class="py-3.5 px-4">
                            @php
                                $roleColors = [
                                    'manager' => 'bg-violet-50 text-violet-700 border-violet-100',
                                    'supervisor' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'cashier' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'warehouse' => 'bg-amber-50 text-amber-700 border-amber-100'
                                ];
                                $colorClass = $roleColors[strtolower($employee->role)] ?? 'bg-slate-50 text-slate-700 border-slate-100';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold border {{ $colorClass }}">
                                {{ ucfirst($employee->role) }}
                            </span>
                        </td>

                        <td class="py-3.5 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('employees.edit', $employee->id) }}"
                                   class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                   title="Edit Karyawan">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>

                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus karyawan ini?')"
                                            class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus Karyawan">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="users" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada data karyawan</p>
                            <p class="text-xs text-slate-400 mt-0.5">Silakan daftarkan akun operasional kru toko Anda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection