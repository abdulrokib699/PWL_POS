<!DOCTYPE html>
<html>
<head>
    <title>Data Level</title>
</head>
<body>
    <h1>Data Level</h1>
    <table border="1">
        <tr>
            <th>Level ID</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Created At</th>
        </tr>
        @foreach($data as $d)
        <tr>
            <td>{{ $d->level_id }}</td>
            <td>{{ $d->level_kode }}</td>
            <td>{{ $d->level_nama }}</td>
            <td>{{ $d->created_at }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>