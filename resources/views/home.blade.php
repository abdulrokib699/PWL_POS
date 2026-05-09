@extends('layouts.template')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Home</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Selamat Datang</h3>
    </div>
    <div class="card-body">
        <p>Ini adalah halaman awal aplikasi POS.</p>
        <p>Gunakan menu di sidebar untuk mengelola data.</p>
    </div>
</div>
@endsection