<!DOCTYPE html>
<html>
<head>
    <title>Kwitansi #{{ $transaksi->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; padding: 30px; background: #fff; }
        .kwitansi { max-width: 750px; margin: 0 auto; border: 2px solid #000; padding: 25px; }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .row { display: flex; justify-content: space-between; margin: 8px 0; }
        .label { width: 160px; font-weight: bold; }
        .value { flex: 1; }
        .total-box { border: 2px solid #000; padding: 10px; text-align: center; margin: 20px 0; font-size: 20px; font-weight: bold; background: #f9f9f9; }
        .footer { display: flex; justify-content: space-between; margin-top: 40px; }
        .ttd { text-align: center; width: 200px; }
        .ttd .garis { margin-top: 80px; border-top: 1px solid #000; padding-top: 5px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
<div class="kwitansi">
    <div class="header">
        <h2>KWITANSI SEWA GEDUNG</h2>
        <p>AdminLTE Sewa Gedung - Tigaraksa, Banten</p>
        <small>No: KWT-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}/{{ date('m/Y', strtotime($transaksi->tanggal)) }}</small>
    </div>

    <div class="row"><div class="label">Telah Terima Dari</div><div class="value">: {{ $transaksi->pelanggan->nama_lengkap ?? '-' }}</div></div>
    <div class="row"><div class="label">Nama Gedung</div><div class="value">: {{ $transaksi->gedung->nama_gedung ?? '-' }}</div></div>
    <div class="row"><div class="label">Tanggal Sewa</div><div class="value">: {{ date('d F Y', strtotime($transaksi->tanggal)) }} Jam {{ $transaksi->jam_masuk }}</div></div>
    <div class="row"><div class="label">Durasi</div><div class="value">: {{ $transaksi->jumlah_jam }} Jam</div></div>
    <div class="row"><div class="label">Keterangan</div><div class="value">: {{ $transaksi->keterangan ?? '-' }}</div></div>

    <div class="total-box">
        Total Pembayaran: Rp. {{ number_format($transaksi->total_pembayaran,0,',','.') }}
    </div>

    <div class="row"><div class="label">Terbilang</div><div class="value">: {{ ucwords(terbilang($transaksi->total_pembayaran)) }} Rupiah</div></div>

    <div class="footer">
        <div class="ttd">
            Penyewa<br>
            <div class="garis">{{ $transaksi->pelanggan->nama_lengkap ?? '________' }}</div>
        </div>
        <div class="ttd">
            Tigaraksa, {{ date('d M Y') }}<br>Admin<br>
            <div class="garis">Rizqi Ardi</div>
        </div>
    </div>

    <div class="no-print" style="text-align:center; margin-top:30px;">
        <button onclick="window.print()" style="padding:10px 20px; background:#000; color:#fff; border:none; cursor:pointer;">🖨️ Print Kwitansi</button>
        <a href="{{ route('transaksis.index') }}" style="padding:10px 20px; background:#666; color:#fff; text-decoration:none;">Kembali</a>
    </div>
</div>
</body>
</html>

@php
function terbilang($angka) {
    $angka = abs($angka);
    $baca = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
    $result = "";
    if ($angka < 12) $result = " ".$baca[$angka];
    elseif ($angka < 20) $result = terbilang($angka-10)." belas";
    elseif ($angka < 100) $result = terbilang($angka/10)." puluh".terbilang($angka%10);
    elseif ($angka < 200) $result = " seratus".terbilang($angka-100);
    elseif ($angka < 1000) $result = terbilang($angka/100)." ratus".terbilang($angka%100);
    elseif ($angka < 2000) $result = " seribu".terbilang($angka-1000);
    elseif ($angka < 1000000) $result = terbilang($angka/1000)." ribu".terbilang($angka%1000);
    elseif ($angka < 1000000000) $result = terbilang($angka/1000000)." juta".terbilang($angka%1000000);
    return $result;
}
@endphp
