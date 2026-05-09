@extends('layouts.template')

@section('title', 'Edit Level')
@section('page-title', 'Edit Level')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/level') }}">Level</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Level</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ url('/level/'.$level->level_id) }}">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kode Level</label>
                <div class="col-sm-10">
                    <input type="text" name="level_kode" class="form-control" value="{{ $level->level_kode }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Level</label>
                <div class="col-sm-10">
                    <input type="text" name="level_nama" class="form-control" value="{{ $level->level_nama }}" required>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ url('/level') }}" class="btn btn-default">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection