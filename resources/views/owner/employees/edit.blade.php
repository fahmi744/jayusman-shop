@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

    <h2 class="text-xl font-semibold mb-5">
        Edit Karyawan
    </h2>

    <form method="POST"
          action="{{ route('employees.update', $employee->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-2">
                Nama
            </label>

            <input
                type="text"
                name="name"
                value="{{ $employee->name }}"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Email
            </label>

            <input
                type="email"
                name="email"
                value="{{ $employee->email }}"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Role
            </label>

            <select
                name="role"
                class="w-full border rounded-lg p-2">

                <option value="manager"
                    {{ $employee->role == 'manager' ? 'selected' : '' }}>
                    Manager
                </option>

                <option value="supervisor"
                    {{ $employee->role == 'supervisor' ? 'selected' : '' }}>
                    Supervisor
                </option>

                <option value="cashier"
                    {{ $employee->role == 'cashier' ? 'selected' : '' }}>
                    Cashier
                </option>

                <option value="warehouse"
                    {{ $employee->role == 'warehouse' ? 'selected' : '' }}>
                    Warehouse
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Cabang
            </label>

            <select
                name="branch_id"
                class="w-full border rounded-lg p-2">

                @foreach($branches as $branch)

                    <option
                        value="{{ $branch->id }}"
                        {{ $employee->branch_id == $branch->id ? 'selected' : '' }}>

                        {{ $branch->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="flex gap-2">

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">

                Update

            </button>

            <a href="{{ route('employees.index') }}"
               class="bg-gray-300 px-4 py-2 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection