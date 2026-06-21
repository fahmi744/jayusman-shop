@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')

<div class="grid grid-cols-3 gap-4">

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">
            Total Pendapatan
        </p>

        <p class="text-2xl font-bold mt-2">
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">
            Jumlah Cabang
        </p>

        <p class="text-2xl font-bold mt-2">
            {{ $branches->count() }}
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">
            Stok Menipis
        </p>

        <p class="text-2xl font-bold mt-2">
            {{ $lowStock->count() }}
        </p>
    </div>

</div>

<div class="grid grid-cols-2 gap-5 mt-5">

    <div class="bg-white rounded-xl border border-gray-200 p-5">

        <h2 class="font-semibold mb-4">
            Daftar Cabang
        </h2>

        <table class="w-full">

            @foreach($branches as $branch)

                <tr class="border-b">

                    <td class="py-3">
                        {{ $branch->name }}
                    </td>

                    <td class="text-right">
                        Aktif
                    </td>

                </tr>

            @endforeach

        </table>

    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">

        <h2 class="font-semibold mb-4">
            Stok Menipis
        </h2>

        @forelse($lowStock as $item)

            <div class="flex justify-between py-2 border-b">

                <span>
                    {{ $item->product->name ?? '-' }}
                </span>

                <span>
                    {{ $item->stock }}
                </span>

            </div>

        @empty

            <p class="text-gray-400">
                Semua stok aman
            </p>

        @endforelse

    </div>

</div>

@endsection