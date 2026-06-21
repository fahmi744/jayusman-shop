    @extends('layouts.app')

    @section('title', 'Data Produk')

    @section('content')

    <div class="bg-white rounded-xl border p-6">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-semibold">
                Daftar Produk
            </h2>

            <a href="{{ route('products.create') }}"
            class="bg-violet-600 text-white px-4 py-2 rounded-lg">
                + Tambah Produk
            </a>
        </div>

        <table class="w-full">

            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">SKU</th>
                    <th class="p-3 text-left">Nama Produk</th>
                    <th class="p-3 text-left">Harga Beli</th>
                    <th class="p-3 text-left">Harga Jual</th>
                    <th class="p-3 text-left">Satuan</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr class="border-b">

                        <td class="p-3">
                            {{ $product->sku }}
                        </td>

                        <td class="p-3">
                            {{ $product->name }}
                        </td>

                        <td class="p-3">
                            Rp {{ number_format($product->cost_price,0,',','.') }}
                        </td>

                        <td class="p-3">
                            Rp {{ number_format($product->selling_price,0,',','.') }}
                        </td>

                        <td class="p-3">
                            {{ $product->unit }}
                        </td>

                        <td class="p-3 text-center">

                        <a href="{{ route('products.edit', $product->id) }}"
                        class="text-blue-600 mr-3">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                class="text-red-600">

                                Hapus

                            </button>

                        </form>

                    </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">
                            Belum ada produk
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @endsection