<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi Donasi {{ $donation->receipt_number ?? $donation->transaction_id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #12355b; margin: 0; padding: 28px; font-size: 12px; }
        .card { border: 1px solid #d9dee5; border-radius: 12px; padding: 28px; }
        .header { border-bottom: 2px solid #d62828; padding-bottom: 16px; margin-bottom: 20px; }
        .logo { height: 42px; margin-bottom: 8px; }
        .eyebrow { font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.5px; color: #d62828; }
        .title { font-size: 20px; font-weight: bold; margin: 4px 0 0; color: #12355b; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: bold; background: #eaf5ee; color: #246b45; margin-top: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td { padding: 10px 0; border-bottom: 1px solid #eef1f5; vertical-align: top; }
        .label { color: #62758a; width: 42%; }
        .value { font-weight: bold; text-align: right; color: #12355b; }
        .amount { font-size: 18px; color: #d62828; }
        .footer { margin-top: 24px; padding-top: 14px; border-top: 1px dashed #d9dee5; font-size: 10px; color: #62758a; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            @if(file_exists(public_path('assets/logo-bmp.png')))
                <img class="logo" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('assets/logo-bmp.png'))) }}" alt="Bakti Merah Putih">
            @endif
            <div class="eyebrow">Bukti Penerimaan Donasi Resmi</div>
            <h1 class="title">Kuitansi Donasi Bakti Merah Putih</h1>
            <div class="badge">{{ $donation->settlement_status === 'settled' ? 'Terverifikasi / Settled' : 'Menunggu Verifikasi' }}</div>
        </div>

        <table>
            <tr>
                <td class="label">Nomor Kuitansi</td>
                <td class="value">{{ $donation->receipt_number ?: 'KWT-' . str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">ID Transaksi</td>
                <td class="value">{{ $donation->transaction_id ?: 'BMP-' . str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Donasi</td>
                <td class="value">{{ ($donation->donated_at ?? $donation->created_at)?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Nama Donatur</td>
                <td class="value">{{ $donation->donor_name ?: ($donation->user?->name ?? 'Hamba Allah') }}</td>
            </tr>
            <tr>
                <td class="label">Program Tujuan</td>
                <td class="value">{{ $donation->campaign?->name ?? 'Program Kebaikan' }}</td>
            </tr>
            <tr>
                <td class="label">Bidang / Kategori</td>
                <td class="value">{{ $donation->campaign?->category ?? 'Sosial & Kemanusiaan' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Donasi</td>
                <td class="value">{{ $donation->donation_type === 'paket' ? ('Paket' . ($donation->package_label ? ' · ' . $donation->package_label : '')) : 'Donasi Umum' }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="value">{{ str_replace('_', ' ', $donation->payment_method ?? 'QRIS') }}</td>
            </tr>
            <tr>
                <td class="label">Nominal Donasi</td>
                <td class="value amount">Rp {{ number_format((int) $donation->amount, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="footer">
            <strong>Yayasan Bakti Merah Putih</strong> — 100% Gerakan Sosial Murni Swasta &amp; Independen.<br>
            Dokumen ini diterbitkan secara otomatis oleh sistem pencatatan donasi Bakti Merah Putih dan sah tanpa tanda tangan basah.
        </div>
    </div>
</body>
</html>
