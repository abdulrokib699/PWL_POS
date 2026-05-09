@extends('layouts.template')

@section('title', 'Daftar Supplier')
@section('page-title', 'Daftar Supplier')
@section('breadcrumb')
    <li class="breadcrumb-item active">Supplier</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $page->title }}</h3>
        <div class="card-tools">
            <a href="{{ url('/supplier/create') }}" class="btn btn-primary btn-sm">Tambah Supplier</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        <table class="table table-bordered table-striped" id="supplier-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Supplier</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('js')
<script>
$(function() {
    $('#supplier-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url('/supplier/list') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'supplier_kode' },
            { data: 'supplier_nama' },
            { data: 'supplier_alamat' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush