@extends('layouts.app')

@section('title', 'Tambah Cabang')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 p-6">

    <h2 class="text-xl font-semibold mb-6">
        Tambah Cabang
    </h2>

    <form method="POST" action="{{ route('branches.store') }}">
        @csrf

        <div class="mb-4">
            <label>Kode Cabang</label>
            <input type="text"
                   name="code"
                   class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label>Nama Cabang</label>
            <input type="text"
                   name="name"
                   class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label>Kota</label>
            <input type="text"
                   name="city"
                   class="w-full border rounded-lg p-2">
        </div>

        <button
            type="submit"
            class="bg-violet-600 text-white px-4 py-2 rounded-lg">

            Simpan

        </button>

    </form>

</div>

@endsection