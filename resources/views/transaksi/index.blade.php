@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Transaksi</h3>
        <a href="{{ route('transaksis.create') }}" class="btn btn-primary btn-sm">+ Tambah Transaksi</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <table class="table table-bordered table-sm">
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Nama Gedung</th>
            <th>Tanggal</th>
            <th>Jam Masuk</th>
            <th>Jumlah Jam</th>
            <th>Total Pembayaran</th>
            <th width="320px">Action</th>
        </tr>
        @foreach ($data as $key => $transaksi)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $transaksi->pelanggan->nama_lengkap ?? $transaksi->pelanggan->nama ?? '-' }}</td>
            <td>{{ $transaksi->gedung->nama_gedung ?? '-' }}</td>
            <td>{{ $transaksi->tanggal }}</td>
            <td>{{ $transaksi->jam_masuk }}</td>
            <td>{{ $transaksi->jumlah_jam }} Jam</td>
            <td>Rp. {{ number_format($transaksi->total_pembayaran, 0, ',', '.') }}</td>
            <td>
                <a class="btn btn-info btn-sm" href="{{ route('transaksis.show',$transaksi->id) }}">Show</a>
                <a class="btn btn-primary btn-sm" href="{{ route('transaksis.edit',$transaksi->id) }}">Edit</a>
                <a class="btn btn-warning btn-sm" href="{{ route('transaksis.kwitansi',$transaksi->id) }}" target="_blank">Kwitansi</a>
                {!! Form::open(['method' => 'DELETE','route' => ['transaksis.destroy', $transaksi->id],'style'=>'display:inline']) !!}
                    {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!}
                {!! Form::close() !!}
            </td>
        </tr>
        @endforeach
    </table>

    {!! $data->links() !!}
</div>
@endsection
