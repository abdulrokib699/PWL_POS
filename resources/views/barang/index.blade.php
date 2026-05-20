@extends('layouts.template')

@section('title', 'Daftar Barang')
@section('page-title', 'Daftar Barang')
@section('breadcrumb')
    <li class="breadcrumb-item active">Barang</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $page->title }}</h3>
        <div class="card-tools">
            <button onclick="modalAction('{{ url('/barang/create_ajax') }}')" class="btn btn-sm btn-success mt-1">Tambah Ajax</button>
            <a href="{{ url('/barang/create') }}" class="btn btn-sm btn-primary mt-1">Tambah Biasa</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <table class="table table-bordered table-striped" id="barang-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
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

var dataBarang;
$(document).ready(function() {
    dataBarang = $('#barang-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url('/barang/list') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'barang_kode' },
            { data: 'barang_nama' },
            { data: 'harga_beli' },
            { data: 'harga_jual' },
            { data: 'kategori_nama', name: 'kategori.kategori_nama' },
            { data: 'supplier_nama', name: 'supplier.supplier_nama' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush