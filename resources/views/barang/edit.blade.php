@extends('layouts.template')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/barang') }}">Barang</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Form Edit Barang</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ url('/barang/'.$barang->barang_id) }}">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kode Barang</label>
                <div class="col-sm-10"><input type="text" name="barang_kode" class="form-control" value="{{ $barang->barang_kode }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Barang</label>
                <div class="col-sm-10"><input type="text" name="barang_nama" class="form-control" value="{{ $barang->barang_nama }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Harga Beli</label>
                <div class="col-sm-10"><input type="number" name="harga_beli" class="form-control" value="{{ $barang->harga_beli }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Harga Jual</label>
                <div class="col-sm-10"><input type="number" name="harga_jual" class="form-control" value="{{ $barang->harga_jual }}" required></div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kategori</label>
                <div class="col-sm-10">
                    <select name="kategori_id" class="form-control" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->kategori_id }}" {{ $kategori->kategori_id == $barang->kategori_id ? 'selected' : '' }}>{{ $kategori->kategori_nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Supplier</label>
                <div class="col-sm-10">
                    <select name="supplier_id" class="form-control" required>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_id }}" {{ $supplier->supplier_id == $barang->supplier_id ? 'selected' : '' }}>{{ $supplier->supplier_nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ url('/barang') }}" class="btn btn-default">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection