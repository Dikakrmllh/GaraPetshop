<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok G-Pets POS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            font-size: 10px;
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #0f766e;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .logo {
            width: 56px;
            height: 56px;
            object-fit: contain;
            float: left;
            margin-right: 12px;
        }

        h1 {
            font-size: 22px;
            margin: 0 0 4px;
            color: #0f766e;
        }

        .subtitle,
        .meta {
            margin: 2px 0;
            color: #4b5563;
        }

        .clear {
            clear: both;
        }

        .summary {
            width: 100%;
            margin: 14px 0;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #d1d5db;
            padding: 8px;
            background: #f9fafb;
        }

        .summary .value {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #d1d5db;
            padding: 5px;
            vertical-align: top;
        }

        table.data th {
            background: #f3f4f6;
            font-weight: bold;
            text-align: left;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #d1d5db;
            color: #6b7280;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        @if ($logoData)
            <img src="{{ $logoData }}" class="logo" alt="Logo G-Pets">
        @endif

        <h1>Laporan Stok Barang</h1>
        <p class="subtitle">G-Pets POS / Gara Petshop</p>
        <p class="meta">Tanggal cetak: {{ $printedAt->format('d/m/Y H:i') }}</p>
        <p class="meta">
            Status stok:
            @if ($status === 'low')
                Stok Rendah
            @elseif ($status === 'safe')
                Aman
            @else
                Semua Status
            @endif
        </p>
        @if ($search)
            <p class="meta">Kata kunci: {{ $search }}</p>
        @endif

        <div class="clear"></div>
    </div>

    <table class="summary">
        <tr>
            <td>Total Produk<br><span class="value">{{ $totalProducts }}</span></td>
            <td>Total Stok Barang<br><span class="value">{{ $totalStock }}</span></td>
            <td>Produk Stok Rendah<br><span class="value">{{ $lowStockCount }}</span></td>
            <td>Nilai Stok<br><span class="value">Rp {{ number_format($stockValue, 0, ',', '.') }}</span></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" width="4%">No</th>
                <th width="10%">Kode</th>
                <th width="21%">Nama Produk</th>
                <th width="14%">Kategori</th>
                <th class="center" width="10%">Stok</th>
                <th class="center" width="10%">Minimum</th>
                <th class="right" width="11%">Harga Beli</th>
                <th class="right" width="12%">Nilai Stok</th>
                <th class="center" width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td class="center">{{ $product->stock }} {{ $product->unit }}</td>
                    <td class="center">{{ $product->minimum_stock }} {{ $product->unit }}</td>
                    <td class="right">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($product->stock * $product->purchase_price, 0, ',', '.') }}</td>
                    <td class="center">
                        {{ $product->stock <= $product->minimum_stock ? 'Stok Rendah' : 'Aman' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Data stok tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari G-Pets POS / Gara Petshop.
    </div>
</body>
</html>
