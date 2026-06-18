<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>Role: {{ $role ?? 'guest' }}</p>

    @if(isset($todayRevenue))
        <p>Pendapatan Hari Ini: {{ $todayRevenue }}</p>
    @endif

    @if(isset($todayTransactionCount))
        <p>Jumlah Transaksi Hari Ini: {{ $todayTransactionCount }}</p>
    @endif

    @if(isset($lowStock) && $lowStock->count())
        <h2>Stok Rendah</h2>
        <ul>
            @foreach($lowStock as $item)
                <li>{{ $item->product->name ?? 'Produk tidak tersedia' }} - Cabang: {{ $item->branch->name ?? $item->branch_id }} (Stok: {{ $item->stock }}, Minimum: {{ $item->min_stock }})</li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada stok rendah.</p>
    @endif
</body>
</html>
