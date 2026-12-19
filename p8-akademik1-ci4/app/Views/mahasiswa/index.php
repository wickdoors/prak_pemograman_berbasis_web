<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="/mahasiswa/tambah">Tambah Mahasiswa</a>
    <br><br>
    <table border="1">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>tanggal_lahir</th>
            <th>email</th>
            <th>prodi</th>
            <th>angkatan</th>
            <th>ipk</th>
            <th>status_aktif</th>
        </tr>
        <?php foreach ($mahasiswa as $mhs): ?>
            <tr>
                <td><?= esc($mhs['nim']); ?></td>
                <td><?= esc($mhs['nama']); ?></td>
                <td><?= esc($mhs['tanggal_lahir']); ?></td>
                <td><?= esc($mhs['email']); ?></td>
                <td><?= esc($mhs['prodi']); ?></td>
                <td><?= esc($mhs['angkatan']); ?></td>
                <td><?= esc($mhs['ipk']); ?></td>
                <td><?= esc($mhs['status_aktif']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>