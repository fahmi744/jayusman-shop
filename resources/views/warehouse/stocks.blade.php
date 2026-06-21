@extends('layouts.app')

@section('title','Data Stok')

@section('content')

<div class="bg-white border rounded-xl p-6">

<table class="w-full">

<thead>
<tr>
    <th>Produk</th>
    <th>Stok</th>
    <th>Min Stock</th>
</tr>
</thead>

<tbody>

@foreach($inventories as $inventory)

<tr>
    <td>{{ $inventory->product->name }}</td>
    <td>{{ $inventory->stock }}</td>
    <td>{{ $inventory->min_stock }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

@endsection