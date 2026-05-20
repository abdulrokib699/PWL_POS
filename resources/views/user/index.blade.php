@extends('layouts.template')

@section('title', 'Daftar User')
@section('page-title', 'Daftar User')
@section('breadcrumb')
    <li class="breadcrumb-item active">User</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $page->title }}</h3>
        <div class="card-tools">
            <button onclick="modalAction('{{ url('/user/create_ajax') }}')" class="btn btn-sm btn-success mt-1">Tambah Ajax</button>
            <a href="{{ url('/user/create') }}" class="btn btn-sm btn-primary mt-1">Tambah Biasa</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row mb-3">
            <div class="col-md-3">
                <label>Filter Level:</label>
                <select id="level_filter" class="form-control">
                    <option value="">- Semua Level -</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->level_id }}">{{ $level->level_nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <table class="table table-bordered table-striped" id="user-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal untuk AJAX -->
<div id="myModal" class="modal fade animate shake" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" data-width="75%" aria-hidden="true"></div>
@endsection

@push('js')
<script>
// Fungsi global untuk memuat modal
function modalAction(url) {
    $('#myModal').load(url, function() {
        $('#myModal').modal('show');
    });
}

var dataUser;
$(document).ready(function() {
    dataUser = $('#user-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url('/user/list') }}",
            type: "POST",
            data: function(d) {
                d.level_id = $('#level_filter').val();
                d._token = "{{ csrf_token() }}";
            }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'username' },
            { data: 'nama' },
            { data: 'level.level_nama', name: 'level.level_nama' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });

    $('#level_filter').change(function() {
        dataUser.ajax.reload();
    });
});
</script>
@endpush