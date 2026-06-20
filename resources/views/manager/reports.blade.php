@extends('layouts.app')

@section('title', 'Laporan Cabang')

@section('content')

<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-5">
        Cetak Laporan
    </h2>

    <form>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label>Tanggal Awal</label>
                <input type="date"
                    class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label>Tanggal Akhir</label>
                <input type="date"
                    class="w-full border rounded-lg p-2">
            </div>

        </div>

        <button
            class="mt-4 bg-violet-600 text-white px-4 py-2 rounded-lg">

            Cetak Laporan

        </button>

    </form>

</div>

@endsection