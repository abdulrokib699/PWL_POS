@extends('layouts.template')

@section('title', 'Tambah Level')
@section('page-title', 'Tambah Level')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/level') }}">Level</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Level</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ url('/level') }}">
            @csrf
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kode Level</label>
                <div class="col-sm-10">
                    <input type="text" name="level_kode" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Level</label>
                <div class="col-sm-10">
                    <input type="text" name="level_nama" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/level') }}" class="btn btn-default">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection