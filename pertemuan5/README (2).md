<div align="center">

# 🎓 LAPORAN TUGAS PRAKTIKUM PEMROGRAMAN BERBASIS WEB (PERTEMUAN 5)
### Studi Kasus: Sistem Manajemen Data Mahasiswa (`akademik1`)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![VS Code](https://img.shields.io/badge/VS%20Code-007ACC?style=for-the-badge&logo=visual-studio-code&logoColor=white)
![Git](https://img.shields.io/badge/Git-F05032?style=for-the-badge&logo=git&logoColor=white)

</div>

---

### 👤 Identitas Praktikan
| Detail | Keterangan |
| :--- | :--- |
| **Nama** | Muhammad Fariz Fahreza |
| **NIM** | (4524210062) |
| **Kelas** | PRAK-PBW-B |

---

## 📌 1. Modifikasi Bermakna pada Program

Pada praktikum kali ini, dilakukan **tiga modifikasi utama** pada sistem manajemen data mahasiswa:

1. **Penambahan Atribut `tanggal_lahir` & Validasi Input (`form.php` & `setup.php`)**
   * Menambahkan input tanggal lahir (`<input type="date" name="tgl_lahir" required>`) pada form agar format tanggal (`YYYY-MM-DD`) sesuai dengan tipe kolom `DATE` pada tabel `mahasiswa`.
   * Menambahkan pengecekan otomatis (`ALTER TABLE`) pada `setup.php` untuk memastikan kolom `tanggal_lahir` tersedia meskipun tabel `mahasiswa` sudah dibuat sebelumnya.

2. **Sanitasi Input & Penanganan Request (`simpan.php`)**
   * Menambahkan validasi metode request `$_SERVER['REQUEST_METHOD'] !== 'POST'`, pembersihan karakter menggunakan `trim()` dan `mysqli_real_escape_string()`, serta *type casting* untuk kolom numerik (`angkatan` dan `ipk`).
   * Menampilkan pesan error spesifik dari `mysqli_error($koneksi)` apabila proses `INSERT` mengalami kegagalan.

3. **Pengembangan Antarmuka Form Modern (CSS Card Layout)**
   * Mengubah form HTML standar menjadi *card container* terpusat di tengah layar dengan tata letak responsif, *focus state* pada input, serta tombol aksi **Simpan** dan **Batal** yang kontras di `form.php`.

---

## 🔍 2. Penjelasan 5 Bagian Kode Paling Penting

> [!NOTE]
> Berikut 5 potongan kode paling penting yang menjadi fondasi utama alur kerja sistem manajemen data mahasiswa beserta penjelasannya:

### 1. Inisialisasi Koneksi & Charset Database (`koneksi.php`)
```php
$koneksi = mysqli_connect($host, $user, $password, $db_name, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");
```
**Penjelasan & Fungsi**: Membuka koneksi antara PHP dan MySQLi menggunakan konfigurasi host (`127.0.0.1`), username, password, nama database (`akademik1`), dan port (`3306`), sekaligus menghentikan skrip secara aman jika koneksi gagal serta mengatur *character set* ke `utf8`.

### 2. DDL Pembuatan Database & Tabel (`setup.php`)
```php
"mahasiswa" => "CREATE TABLE IF NOT EXISTS mahasiswa (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(15) NOT NULL UNIQUE,
    tanggal_lahir DATE NOT NULL,
    prodi VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    angkatan YEAR NOT NULL,
    ipk DECIMAL(3,2) DEFAULT 0.00
) ENGINE=InnoDB"
```
**Penjelasan & Fungsi**: Menyiapkan database `akademik1` dan struktur tabel relasional (`mahasiswa`, `dosen`, `matakuliah`) secara otomatis menggunakan perintah DDL (`CREATE TABLE IF NOT EXISTS`), dengan `nim` dan `email` diatur `UNIQUE` untuk mencegah duplikasi data.

### 3. Input Tanggal Lahir & Validasi Tipe Data pada Form (`form.php`)
```html
<div class="form-group">
    <label for="tgl_lahir">Tanggal Lahir</label>
    <input type="date" id="tgl_lahir" name="tgl_lahir" required>
</div>
<div class="form-group">
    <label for="ipk">IPK</label>
    <input type="number" id="ipk" name="ipk" step="0.01" min="0" max="4" placeholder="Contoh: 3.85" required>
</div>
```
**Penjelasan & Fungsi**: Memanfaatkan tipe input HTML5 (`date` dan `number`) dengan batasan atribut `min`, `max`, `step="0.01"`, dan `required` sehingga data yang dikirimkan pengguna sudah tervalidasi di sisi klien sebelum diproses server.

### 4. Penangkapan & Sanitasi Data Form (`simpan.php`)
```php
$nim           = mysqli_real_escape_string($koneksi, trim($_POST['nim'] ?? ''));
$nama          = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
$tanggal_lahir = mysqli_real_escape_string($koneksi, trim($_POST['tgl_lahir'] ?? ''));
$email         = mysqli_real_escape_string($koneksi, trim($_POST['email'] ?? ''));
$prodi         = mysqli_real_escape_string($koneksi, trim($_POST['prodi'] ?? ''));
$angkatan      = (int) ($_POST['angkatan'] ?? 0);
$ipk           = (float) ($_POST['ipk'] ?? 0);
```
**Penjelasan & Fungsi**: Menangkap seluruh nilai input yang dikirim pengguna dari form melalui metode `POST`, membersihkan spasi berlebih dengan `trim()`, mengamankan string input dengan `mysqli_real_escape_string()`, serta memastikan tipe data numerik sesuai struktur tabel.

### 5. Eksekusi Query Insert Data (`simpan.php`)
```php
$sql = "INSERT INTO mahasiswa (nim, nama, tanggal_lahir, email, prodi, angkatan, ipk)
        VALUES ('$nim', '$nama', '$tanggal_lahir', '$email', '$prodi', $angkatan, $ipk)";

$query = mysqli_query($koneksi, $sql);
```
**Penjelasan & Fungsi**: Menjalankan perintah DML `INSERT` melalui `mysqli_query` untuk menyimpan data mahasiswa baru—termasuk kolom `tanggal_lahir`—ke dalam tabel `mahasiswa`.

---

## 📸 3. Bukti Eksekusi Program (Screenshots)

### 🔹 Sebelum Modifikasi
*(Tampilan awal form mentah sebelum ditambahkan styling CSS dan kolom tanggal lahir)*

![Form Sebelum Modifikasi](SS/sebelum1.png)

### 🔹 Sesudah Modifikasi
*(Tampilan Form Card Modern, Respon Penyimpanan Data, dan Data di phpMyAdmin)*

![Form Input Modern](SS/input.png)

![Respon Berhasil Simpan](SS/behasil.png)

![Data Mahasiswa Sesudah Perbaikan](SS/sesudah.png)

![Struktur Database akademik1 di phpMyAdmin](SS/sesudah1.jpg)

---

## 🛠️ 4. Penanganan Kendala (Error & Fix)

![Kondisi Kolom tanggal_lahir NULL](SS/error.jpg)

| Kategori | Detail Permasalahan | Solusi & Langkah Perbaikan |
| :--- | :--- | :--- |
| **Data Kosong (`NULL`)** | Kolom `tanggal_lahir` pada salah satu baris data mahasiswa tercatat `NULL` di tabel `mahasiswa`. | Melengkapi nilai `tanggal_lahir` pada data yang bersangkutan (`2005-01-15`) serta memastikan kolom `tanggal_lahir` ada di skema tabel (`setup.php`) dan ikut diproses saat `INSERT` (`simpan.php`). |
| **Tabel Belum Tersedia** | Terjadi error saat proses penyimpanan karena tabel `mahasiswa` belum dibuat di database `akademik1`. | Menjalankan file **`setup.php`** terlebih dahulu melalui browser agar database dan seluruh tabel terbentuk otomatis. |

---

<div align="center">
  <sub>Dibuat untuk Tugas Laporan Praktikum Pemrograman Berbasis Web - 2026</sub>
</div>