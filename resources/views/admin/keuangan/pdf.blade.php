<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 3px double #333; pb: 10px; mb: 20px; }
        .header h2 { margin: 0; text-transform: uppercase; color: #065f46; } /* Warna Hijau Emerald */
        .header p { margin: 5px 0; font-size: 12px; }
        
        .info-table { width: 100%; mb: 20px; font-size: 12px; }
        
        table.main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.main-table th { bg-color: #f0fdf4; border: 1px solid #ddd; padding: 10px; font-size: 11px; text-transform: uppercase; }
        table.main-table td { border: 1px solid #ddd; padding: 8px; font-size: 11px; }
        
        .footer-summary { margin-top: 30px; float: right; width: 300px; }
        .summary-row { font-size: 12px; margin-bottom: 5px; }
        .font-bold { font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $siteSettings['nama_masjid'] ?? 'MASJID AL-IKHLAS' }}</h2>
        <p>{{ $siteSettings['alamat'] ?? 'Alamat belum diatur di konfigurasi' }}</p>
        <p>Email: {{ $siteSettings['email_kontak'] ?? '-' }} | WhatsApp: {{ $siteSettings['nomor_hp'] ?? '-' }}</p>
    </div>

    <h4 style="text-align: center; text-decoration: underline;">LAPORAN TRANSPARANSI KAS</h4>
    <p style="font-size: 10px; text-align: center;">Periode Laporan: Per Tanggal {{ $tanggalCetak }}</p>

    <table class="main-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th class="text-right">Masuk (Rp)</th>
                <th class="text-right">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->keterangan }}</td>
                <td class="text-right">{{ $row->jenis == 'masuk' ? number_format($row->nominal, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $row->jenis == 'keluar' ? number_format($row->nominal, 0, ',', '.') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-summary">
        <div class="summary-row">Total Pemasukan: <span class="font-bold">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span></div>
        <div class="summary-row">Total Pengeluaran: <span class="font-bold">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span></div>
        <hr>
        <div class="summary-row font-bold" style="font-size: 14px; color: #065f46;">
            Saldo Akhir: Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
        </div>
    </div>
</body>
</html>