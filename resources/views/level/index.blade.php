@extends('layouts.template')

@section('title', 'Daftar Level')
@section('page-title', 'Daftar Level')
@section('breadcrumb')
    <li class="breadcrumb-item active">Level</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $page->title }}</h3>
        <div class="card-tools">
            <button onclick="modalAction('{{ url('/level/create_ajax') }}')" class="btn btn-sm btn-success mt-1">Tambah Ajax</button>
            <a href="{{ url('/level/create') }}" class="btn btn-sm btn-primary mt-1">Tambah Biasa</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered table-striped" id="level-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Level</th>
                    <th>Nama Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="myModal" class="modal fade animate shake" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" data-width="75%" aria-hidden="true"></div>
@endsection

@push('js')
<script>
function modalAction(url) {
    $('#myModal').load(url, function() {
        $('#myModal').modal('show');
    });
}

var dataLevel;
$(document).ready(function() {
    dataLevel = $('#level-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url('/level/list') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'level_kode' },
            { data: 'level_nama' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush