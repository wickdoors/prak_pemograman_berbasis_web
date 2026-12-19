<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form action="/mahasiswa/simpan" method="post">
        NIM:
        <input type="text" name="nim" required>
        <br><br>
        Nama:
        <input type="text" name="nama" required>
        <br><br>
        Tanggal Lahir:
        <input type="date" name="tanggal_lahir" required>
        <br><br>
        Email:
        <input type="email" name="email" required>
        <br><br>
        Prodi:
        <input type="text" name="prodi" required>
        <br><br>
        Angkatan:
        <input type="number" name="angkatan" required>
        <br><br>
        IPK:
        <input type="number" step="0.01" name="ipk" required>        <br><br>
        Status Aktif:
        <input type="text" name="status_aktif" required>
        <br><br>
        <input type="submit" value="Simpan">
    </form>
</body>
</html>