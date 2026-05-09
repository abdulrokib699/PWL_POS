@extends('layouts.template')

@section('title', 'Detail Supplier')
@section('page-title', 'Detail Supplier')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/supplier') }}">Supplier</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Detail Supplier</h3></div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $supplier->supplier_id }}</td></tr>
            <tr><th>Kode Supplier</th><td>{{ $supplier->supplier_kode }}</td></tr>
            <tr><th>Nama Supplier</th><td>{{ $supplier->supplier_nama }}</td></tr>
            <tr><th>Alamat</th><td>{{ $supplier->supplier_alamat }}</td></tr>
        </table>
        <a href="{{ url('/supplier') }}" class="btn btn-default">Kembali</a>
    </div>
</div>
@endsection