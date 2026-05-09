@extends('layouts.template')

@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/barang') }}">Barang</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Detail Barang</h3></div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $barang->barang_id }}</td></tr>
            <tr><th>Kode Barang</th><td>{{ $barang->barang_kode }}</td></tr>
            <tr><th>Nama Barang</th><td>{{ $barang->barang_nama }}</td></tr>
            <tr><th>Harga Beli</th><td>{{ $barang->harga_beli }}</td></tr>
            <tr><th>Harga Jual</th><td>{{ $barang->harga_jual }}</td></tr>
            <tr><th>Kategori</th><td>{{ $barang->kategori->kategori_nama ?? '-' }}</td></tr>
            <tr><th>Supplier</th><td>{{ $barang->supplier->supplier_nama ?? '-' }}</td></tr>
            <tr><th>Created At</th><td>{{ $barang->created_at }}</td></tr>
            <tr><th>Updated At</th><td>{{ $barang->updated_at }}</td></tr>
        </table>
        <a href="{{ url('/barang') }}" class="btn btn-default">Kembali</a>
    </div>
</div>
@endsection