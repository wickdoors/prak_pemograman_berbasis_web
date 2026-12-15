<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$nim           = mysqli_real_escape_string($koneksi, trim($_POST['nim'] ?? ''));
$nama          = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
$tanggal_lahir = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir'] ?? ''));
$email         = mysqli_real_escape_string($koneksi, trim($_POST['email'] ?? ''));
$prodi         = mysqli_real_escape_string($koneksi, trim($_POST['prodi'] ?? ''));
$angkatan      = (int) ($_POST['angkatan'] ?? 0);
$ipk           = (float) ($_POST['ipk'] ?? 0);

if (empty($nim) || empty($nama) || empty($tanggal_lahir) || empty($email) || empty($prodi)) {
    die("Semua field wajib diisi!");
}

$sql = "INSERT INTO mahasiswa (nim, nama, tanggal_lahir, email, prodi, angkatan, ipk)
        VALUES ('$nim', '$nama', '$tanggal_lahir', '$email', '$prodi', $angkatan, $ipk)";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    echo "Data berhasil disimpan.";
} else {
    echo "Data gagal disimpan: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>