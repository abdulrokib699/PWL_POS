<!DOCTYPE html>
<html>
<head>
    <title>Daftar User</title>
</head>
<body>
    <h1>Data User</h1>
    <table border="1">
        <thead>
            <tr><th>ID</th><th>Username</th><th>Nama</th><th>Level ID</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->user_id }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->nama }}</td>
                <td>{{ $u->level_id }}</td>
                <td><a href="/user/ubah/{{ $u->user_id }}">Ubah</a> | <a href="/user/hapus/{{ $u->user_id }}">Hapus</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="/user/tambah">+ Tambah User</a>
</body>
</html>