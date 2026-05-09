@extends('layouts.template')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/kategori') }}">Kategori</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Kategori</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $kategori->kategori_id }}</td>
            </tr>
            <tr>
                <th>Kode Kategori</th>
                <td>{{ $kategori->kategori_kode }}</td>
            </tr>
            <tr>
                <th>Nama Kategori</th>
                <td>{{ $kategori->kategori_nama }}</td>
            </tr>
        </table>
        <a href="{{ url('/kategori') }}" class="btn btn-default">Kembali</a>
    </div>
</div>
@endsection