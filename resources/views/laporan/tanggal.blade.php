@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Laporan per Tanggal</h3>

    <form action="{{ route('laporans.tanggal') }}" method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal ?? date('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Cari</button>
                @if($tanggal)
                <a href="{{ route('laporans.print', $tanggal) }}" target="_blank" class="btn btn-success">Print</a>
                @endif
            </div>
        </div>
    </form>

    @if(!empty($data) && count($data) > 0)
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Gedung</th>
            <th>Jam</th>
            <th>Total</th>
        </tr>
        @foreach($data as $i => $t)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $t->pelanggan->nama_lengkap ?? '-' }}</td>
            <td>{{ $t->gedung->nama_gedung ?? '-' }}</td>
            <td>{{ $t->jam_masuk }} ({{ $t->jumlah_jam }} Jam)</td>
            <td>Rp. {{ number_format($t->total_pembayaran,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>
    @elseif($tanggal)
        <p>Tidak ada data untuk tanggal {{ $tanggal }}</p>
    @endif
</div>
@endsection
