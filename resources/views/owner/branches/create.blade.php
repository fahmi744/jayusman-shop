@extends('layouts.app')

@section('title', 'Tambah Cabang')

@section('content')

<div class="max-w-3xl bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6">
    <div class="border-b border-slate-100 pb-4 mb-6">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">
            Registrasi Cabang Baru
        </h2>
        <p class="text-xs text-slate-400 mt-0.5">
            Lengkapi formulir di bawah ini dengan valid untuk menambahkan titik cabang baru.
        </p>
    </div>

    <form method="POST" action="{{ route('branches.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Cabang -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kode Cabang</label>
                <input type="text"
                       name="code"
                       placeholder="Contoh: CBG-01"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all">
            </div>

            <!-- Nama Cabang -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Cabang</label>
                <input type="text"
                       name="name"
                       placeholder="Contoh: Jayusman Dago"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kota -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kota</label>
                <input type="text"
                       name="city"
                       placeholder="Contoh: Bandung"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all">
            </div>

            <!-- Telepon -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor Telepon</label>
                <input type="text"
                       name="phone"
                       placeholder="Contoh: 0812345678"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all">
            </div>
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap</label>
            <input type="text"
                   name="address"
                   placeholder="Nama jalan, nomor gedung, RT/RW..."
                   required
                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all">
        </div> 

        <!-- Status -->
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status Operasional</label>
            <select name="is_active" 
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-white transition-all appearance-none cursor-pointer">
                <option value="1">Aktif (Bisa Digunakan Transaksi)</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('branches.index') }}" 
               class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all cursor-pointer">
                Simpan Cabang
            </button>
        </div>

    </form>
</div>

@endsection