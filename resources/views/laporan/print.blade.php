<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi {{ $tanggal }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #f0f0f0; }
        .text-right { text-align: right; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <h2>Laporan Sewa Gedung</h2>
    <p>Tanggal: {{ $tanggal }}</p>

    <div class="no-print" style="text-align: center; margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 15px; background: #3490dc; color: white; border: none; cursor: pointer;">Print / Simpan PDF</button>
        <a href="{{ url()->previous() }}" style="padding: 8px 15px; background: #6c757d; color: white; text-decoration: none;">Kembali</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Nama Gedung</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jumlah Jam</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; $grandTotal = 0; @endphp
            @foreach ($data as $transaksi)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $transaksi->pelanggan->nama_lengkap ?? '-' }}</td>
                <td>{{ $transaksi->gedung->nama_gedung ?? '-' }}</td>
                <td>{{ $transaksi->tanggal }}</td>
                <td>{{ $transaksi->jam_masuk }}</td>
                <td>{{ $transaksi->jumlah_jam }} Jam</td>
                <td>Rp. {{ number_format($transaksi->total_pembayaran, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += $transaksi->total_pembayaran; @endphp
            @endforeach
            <tr>
                <th colspan="6" class="text-right">Grand Total</th>
                <th>Rp. {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <script>
        // auto print kalau mau, hapus // di bawah
        // window.print();
    </script>
</body>
</html>
