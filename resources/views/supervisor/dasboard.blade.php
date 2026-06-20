@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Supervisor</h2>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Transaksi Hari Ini</h5>
                    <h2>125</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Pendapatan</h5>
                    <h2>Rp 15.500.000</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Kasir Aktif</h5>
                    <h2>5 Orang</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-4">
        <div class="card-header">
            Monitoring Transaksi
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kasir</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Anisa</td>
                        <td>Indomie Goreng</td>
                        <td>3</td>
                        <td>Rp 12.000</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Rizki</td>
                        <td>Aqua</td>
                        <td>5</td>
                        <td>Rp 15.000</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Dewi</td>
                        <td>Teh Botol</td>
                        <td>2</td>
                        <td>Rp 10.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection