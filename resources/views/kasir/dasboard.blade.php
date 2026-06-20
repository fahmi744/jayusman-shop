@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Dashboard Kasir</h2>

    <div class="card mt-3">
        <div class="card-body">
            <h5>Informasi Kasir</h5>

            <p>Nama : Anisa</p>
            <p>Shift : Pagi</p>
            <p>Status : Aktif</p>
        </div>
    </div>

    <div class="card mt-4">

        <div class="card-header">
            Transaksi Penjualan
        </div>

        <div class="card-body">

            <form>

                <div class="mb-3">
                    <label>Produk</label>

                    <select class="form-control">
                        <option>Indomie Goreng</option>
                        <option>Aqua</option>
                        <option>Teh Botol</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" class="form-control">
                </div>

                <button class="btn btn-success">
                    Simpan Transaksi
                </button>

                <button class="btn btn-primary">
                    Cetak Struk
                </button>

            </form>

        </div>

    </div>

</div>
@endsection