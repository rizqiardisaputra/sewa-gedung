@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Transaksi</h2>

    {!! Form::model($transaksi, ['route' => ['transaksis.update', $transaksi->id], 'method' => 'PATCH']) !!}

        <div class="form-group">
            <label>Pelanggan</label>
            {!! Form::select('id_pelanggan', $pelanggan, null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <label>Gedung</label>
            {!! Form::select('id_gedung', $gedung, null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            {!! Form::date('tanggal', null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <label>Jam Masuk</label>
            {!! Form::time('jam_masuk', null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <label>Jumlah Jam</label>
            {!! Form::number('jumlah_jam', null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            {!! Form::text('keterangan', null, ['class' => 'form-control']) !!}
        </div>

        <br>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Batal</a>

    {!! Form::close() !!}
</div>
@endsection
