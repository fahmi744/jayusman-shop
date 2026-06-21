@extends('layouts.app')

@section('title', 'Karyawan Cabang')

@section('content')

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Tim Operasional Toko</h2>
        <p class="text-xs text-slate-400 mt-0.5">Daftar rekan kerja, kru kasir, dan staf gudang yang aktif di cabang ini.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">Nama Rekan</th>
                    <th class="py-3 px-4">Kontak Email</th>
                    <th class="py-3 px-6">Hak Akses / Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($employees as $employee)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-6 font-semibold text-slate-900">
                            {{ $employee->name }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $employee->email }}
                        </td>
                        <td class="py-3.5 px-6">
                            @php
                                $badgeStyle = match(strtolower($employee->role)) {
                                    'supervisor' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'cashier' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'warehouse' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    default => 'bg-slate-50 text-slate-700 border-slate-100'
                                };
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 border text-xs font-semibold rounded-lg {{ $badgeStyle }}">
                                {{ ucfirst($employee->role) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection