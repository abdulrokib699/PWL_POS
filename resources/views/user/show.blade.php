@extends('layouts.template')

@section('title', 'Detail User')
@section('page-title', 'Detail User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/user') }}">User</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail User</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $user->user_id }}</td></tr>
            <tr><th>Username</th><td>{{ $user->username }}</td></tr>
            <tr><th>Nama</th><td>{{ $user->nama }}</td></tr>
            <tr><th>Level</th><td>{{ $user->level->level_nama ?? '-' }}</td></tr>
            <tr><th>Created At</th><td>{{ $user->created_at }}</td></tr>
        </table>
        <a href="{{ url('/user') }}" class="btn btn-default">Kembali</a>
    </div>
</div>
@endsection