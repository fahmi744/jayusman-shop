@extends('layouts.app')

@section('title', 'Edit Cabang')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 p-6">

    <h2 class="text-xl font-semibold mb-6">
        Edit Cabang
    </h2>

    <form method="POST"
          action="{{ route('branches.update', $branch->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Kode Cabang</label>
            <input type="text"
                   name="code"
                   value="{{ $branch->code }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label>Nama Cabang</label>
            <input type="text"
                   name="name"
                   value="{{ $branch->name }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label>Kota</label>
            <input type="text"
                   name="city"
                   value="{{ $branch->city }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg">

            Update

        </button>

    </form>

</div>

@endsection