@extends('layouts.app')
@section('content')
<div class="container" id="area-print">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Laporan Keuangan - Per Tahun & Per Bulan</h3>
            <small class="text-muted">Rekap, bukan kwitansi harian</small>
        </div>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-dark btn-sm">🖨 Print / PDF</button>
        </div>
    </div>

    <form method="GET" action="{{ route('laporans.keuangan') }}" class="row mb-3 no-print">
        <div class="col-md-3">
            <select name="tahun" class="form-control" onchange="this.form.submit()">
                @foreach($perTahun as $row)
                <option value="{{ $row->tahun }}" {{ $tahunDipilih == $row->tahun ? 'selected' : '' }}>{{ $row->tahun }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card bg-success text-white p-3 mb-3">
        <h4 class="mb-0">Tahun {{ $tahunDipilih }}: Rp. {{ number_format($totalTahunIni,0,',','.') }} dari {{ $jmlTahunIni }} transaksi</h4>
    </div>

    <div class="row">
        <div class="col-md-4">
            <h6>Rekap Semua Tahun</h6>
            <table class="table table-bordered table-sm">
                <thead><tr><th>Tahun</th><th>Jml</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach($perTahun as $row)
                    <tr>
                        <td>{{ $row->tahun }}</td>
                        <td>{{ $row->jml_transaksi }}</td>
                        <td>Rp. {{ number_format($row->total_pendapatan,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="col-md-8">
            <h6>Rincian Bulan di {{ $tahunDipilih }} (Hanya yang ada transaksi)</h6>
            <table class="table table-bordered table-sm">
                <thead><tr><th>Bulan</th><th>Jml Transaksi</th><th>Pendapatan</th></tr></thead>
                <tbody>
                    @forelse($perBulan as $row)
                    <tr>
                        <td>{{ DateTime::createFromFormat('!m', $row->bulan)->format('F') }} ({{ $row->bulan }})</td>
                        <td>{{ $row->jml_transaksi }}</td>
                        <td>Rp. {{ number_format($row->total_pendapatan,0,',','.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center">Belum ada transaksi di tahun {{ $tahunDipilih }}</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="font-weight:bold; background:#f8f9fa;">
                        <td>Total {{ $tahunDipilih }}</td>
                        <td>{{ $jmlTahunIni }}</td>
                        <td>Rp. {{ number_format($totalTahunIni,0,',','.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, .main-header, .main-footer, .control-sidebar { display:none !important; }
    .content-wrapper { margin:0 !important; padding:0 !important; }
    #area-print { padding:20px; }
}
</style>
@endsection
