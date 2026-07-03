<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan G-Pets POS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            font-size: 11px;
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
            font-size: 15px;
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
            padding: 6px;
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

        .note {
            margin: 10px 0;
            color: #6b7280;
            font-size: 10px;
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

        <h1>Laporan Penjualan</h1>
        <p class="subtitle">G-Pets POS / Gara Petshop</p>
        <p class="meta">Tanggal cetak: {{ $printedAt->format('d/m/Y H:i') }}</p>
        <p class="meta">
            Periode:
            @if ($startDate || $endDate)
                {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal data' }}
                sampai
                {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Akhir data' }}
            @else
                Semua periode
            @endif
        </p>
        @if ($search)
            <p class="meta">Kata kunci: {{ $search }}</p>
        @endif

        <div class="clear"></div>
    </div>

    @if (! $startDate && ! $endDate)
        <p class="note">Catatan: gunakan filter periode jika data transaksi terlalu banyak saat dicetak.</p>
    @endif

    <table class="summary">
        <tr>
            <td>Total Transaksi<br><span class="value">{{ $totalTransactions }}</span></td>
            <td>Total Item Terjual<br><span class="value">{{ $totalItemsSold }}</span></td>
            <td>Total Pendapatan<br><span class="value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" width="4%">No</th>
                <th width="17%">Kode Transaksi</th>
                <th width="12%">Tanggal</th>
                <th width="14%">Kasir</th>
                <th class="center" width="9%">Item</th>
                <th class="right" width="14%">Total</th>
                <th class="right" width="14%">Bayar</th>
                <th class="right" width="14%">Kembalian</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $sale->transaction_code }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->user->name ?? '-' }}</td>
                    <td class="center">{{ $sale->items_quantity ?? 0 }}</td>
                    <td class="right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Data penjualan tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari G-Pets POS / Gara Petshop.
    </div>
</body>
</html>
