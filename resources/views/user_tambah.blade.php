<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>
    <h1>Tambah User Baru</h1>
    <form method="POST" action="/user/tambah_simpan">
        @csrf
        <label>Level ID:</label>
        <input type="number" name="level_id" required><br><br>

        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Nama:</label>
        <input type="text" name="nama" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="/user">Kembali ke Daftar User</a>
</body>
</html>