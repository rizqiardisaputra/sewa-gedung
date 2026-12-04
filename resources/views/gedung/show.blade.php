@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Detail Gedung</h2>
        </div>

        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('gedungs.index') }}">
                Back
            </a>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Nama Gedung:</strong>
            {{ $gedung->nama_gedung }}
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Lokasi:</strong>
            {{ $gedung->lokasi }}
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Kapasitas:</strong>
            {{ $gedung->kapasitas }}
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Tarif:</strong>
            {{ $gedung->tarif }}
        </div>
    </div>

</div>

@endsection
