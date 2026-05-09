@extends('layouts.template')

@section('title', 'Detail Level')
@section('page-title', 'Detail Level')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/level') }}">Level</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Level</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $level->level_id }}</td></tr>
            <tr><th>Kode Level</th><td>{{ $level->level_kode }}</td></tr>
            <tr><th>Nama Level</th><td>{{ $level->level_nama }}</td></tr>
        </table>
        <a href="{{ url('/level') }}" class="btn btn-default">Kembali</a>
    </div>
</div>
@endsection