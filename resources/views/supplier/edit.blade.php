@extends('layouts.template')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/supplier') }}">Supplier</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Form Edit Supplier</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ url('/supplier/'.$supplier->supplier_id) }}">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kode Supplier</label>
                <div class="col-sm-10"><input type="text" name="supplier_kode" class="form-control" value="{{ $supplier->supplier_kode }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Supplier</label>
                <div class="col-sm-10"><input type="text" name="supplier_nama" class="form-control" value="{{ $supplier->supplier_nama }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Alamat</label>
                <div class="col-sm-10"><textarea name="supplier_alamat" class="form-control" rows="3" required>{{ $supplier->supplier_alamat }}</textarea></div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ url('/supplier') }}" class="btn btn-default">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection