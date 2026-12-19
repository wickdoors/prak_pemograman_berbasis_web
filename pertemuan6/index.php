<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
$total = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f4f5f7;
            color: #111827;
            margin: 0;
            padding: 24px;
        }
        .box {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .top h2 { margin: 0; font-size: 20px; }
        .sub { color: #6b7280; font-size: 13px; margin-top: 2px; }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-primary { background: #111827; color: #fff; }
        .btn-primary:hover { background: #374151; }
        .btn-edit { background: #e5e7eb; color: #111827; padding: 5px 9px; font-size: 12px; }
        .btn-del { background: #fee2e2; color: #991b1b; padding: 5px 9px; font-size: 12px; }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background: #f9fafb;
            font-size: 12px;
            text-transform: uppercase;
            color: #4b5563;
        }
        tr:hover td { background: #f9fafb; }
    </style>
</head>
<body>

<div class="box">
    <div class="top">
        <div>
            <h2>Data Mahasiswa</h2>
            <div class="sub">Total: <?= $total ?> mahasiswa</div>
        </div>
        <a href="create.php" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Prodi</th>
                    <th>Angkatan</th>
                    <th>IPK</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($m = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= htmlspecialchars($m['nim']) ?></td>
                    <td><?= htmlspecialchars($m['nama']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['prodi']) ?></td>
                    <td><?= htmlspecialchars($m['angkatan']) ?></td>
                    <td><?= htmlspecialchars($m['ipk']) ?></td>
                    <td>
                        <a class="btn btn-edit" href="edit.php?nim=<?= urlencode($m['nim']) ?>">Edit</a>
                        <a class="btn btn-del" href="delete.php?nim=<?= urlencode($m['nim']) ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>