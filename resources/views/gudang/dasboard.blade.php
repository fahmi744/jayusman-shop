@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Dashboard Gudang</h2>

    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Stok</h5>
                    <h2>1.250 Item</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Barang Menipis</h5>
                    <h2>12 Item</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header">
            Kelola Stok
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Indomie Goreng</td>
                        <td>200</td>
                        <td>Normal</td>
                    </tr>

                    <tr>
                        <td>Aqua</td>
                        <td>15</td>
                        <td>
                            <span class="badge bg-danger">
                                Menipis
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>Teh Botol</td>
                        <td>50</td>
                        <td>Normal</td>
                    </tr>

                </tbody>

            </table>

            <button class="btn btn-success">
                Barang Masuk
            </button>

            <button class="btn btn-warning">
                Barang Keluar
            </button>

            <button class="btn btn-primary">
                Update Stok
            </button>

        </div>

    </div>

</div>
@endsection