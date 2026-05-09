@extends('layouts.template')

@section('title', 'Tambah Supplier')
@section('page-title', 'Tambah Supplier')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/supplier') }}">Supplier</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Form Tambah Supplier</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ url('/supplier') }}">
            @csrf
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kode Supplier</label>
                <div class="col-sm-10"><input type="text" name="supplier_kode" class="form-control" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Supplier</label>
                <div class="col-sm-10"><input type="text" name="supplier_nama" class="form-control" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Alamat</label>
                <div class="col-sm-10"><textarea name="supplier_alamat" class="form-control" rows="3" required></textarea></div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/supplier') }}" class="btn btn-default">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection