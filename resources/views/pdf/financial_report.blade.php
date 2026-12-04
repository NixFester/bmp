<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Donasi {{ ucfirst($period) }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #12355b; font-size: 11px; margin: 0; padding: 24px; }
        .header { border-bottom: 2px solid #12355b; padding-bottom: 12px; margin-bottom: 18px; }
        .eyebrow { font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.4px; color: #d62828; }
        h1 { font-size: 18px; margin: 4px 0; color: #12355b; }
        .meta { color: #62758a; font-size: 10px; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .summary td { border: 1px solid #dfe5ea; padding: 10px; width: 33.3%; background: #fbfaf7; }
        .summary-label { font-size: 9px; text-transform: uppercase; color: #62758a; font-weight: bold; }
        .summary-value { font-size: 14px; font-weight: bold; margin-top: 4px; color: #12355b; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border-bottom: 1px solid #dfe5ea; padding: 8px 6px; text-align: left; }
        table.data th { background: #f5f6f8; font-size: 9px; text-transform: uppercase; color: #62758a; }
        .right { text-align: right; }
        .settled { color: #16813d; font-weight: bold; }
        .unsettled { color: #8a6910; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyebrow">Yayasan Bakti Merah Putih · Rekap Audit Keuangan</div>
        <h1>Laporan Donasi {{ ucfirst($period) }}</h1>
        <div class="meta">Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB · {{ $rows->count() }} transaksi</div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Tercatat</div>
                <div class="summary-value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Dana Settled</div>
                <div class="summary-value" style="color: #16813d;">Rp {{ number_format($settledAmount, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Dana Unsettled</div>
                <div class="summary-value" style="color: #8a6910;">Rp {{ number_format($unsettledAmount, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Donatur</th>
                <th>Program</th>
                <th>Jenis</th>
                <th>Metode</th>
                <th>Status</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $item)
                <tr>
                    <td>{{ $item->transaction_id ?: 'BMP-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ ($item->donated_at ?? $item->created_at)?->timezone('Asia/Jakarta')->format('d M Y') }}</td>
                    <td>{{ $item->donor_name ?: ($item->user?->name ?? 'Hamba Allah') }}</td>
                    <td>{{ $item->campaign?->name ?? 'Program Donasi' }}</td>
                    <td>{{ $item->donation_type === 'paket' ? 'Paket' : 'Umum' }}</td>
                    <td>{{ str_replace('_', ' ', $item->payment_method ?? 'QRIS') }}</td>
                    <td class="{{ $item->settlement_status === 'settled' ? 'settled' : 'unsettled' }}">
                        {{ $item->settlement_status === 'settled' ? 'Settled' : 'Unsettled' }}
                    </td>
                    <td class="right">Rp {{ number_format((int) $item->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px; color: #62758a;">Tidak ada transaksi pada periode atau filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
