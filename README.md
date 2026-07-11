# Sistem Manajemen Buku Perpustakaan

Aplikasi web sederhana untuk mengelola data buku perpustakaan menggunakan **CodeIgniter 4**.

Aplikasi ini memiliki fitur CRUD (Create, Read, Update, Delete) data buku, validasi form, serta notifikasi status proses.

---

## Teknologi yang Digunakan

- PHP 8+
- CodeIgniter 4
- MySQL
- Bootstrap 5
- XAMPP (Apache & MySQL)

---

## Fitur Aplikasi

### Manajemen Buku

Data buku yang dikelola:

- ISBN
- Judul Buku
- Penulis
- Tahun Terbit
- Stok

Fitur yang tersedia:

Menampilkan daftar buku
Menambahkan buku baru
Mengubah data buku
Menghapus data buku
Pencarian buku
Validasi input form
Notifikasi berhasil/gagal

---

## Struktur Database

Nama database:

```
perpustakaan
```

Tabel:

```
buku
```

Struktur tabel:

| Field   | Tipe Data |
| ------- | --------- |
| id      | INT       |
| isbn    | VARCHAR   |
| judul   | VARCHAR   |
| penulis | VARCHAR   |
| tahun   | INT       |
| stok    | INT       |

---

## Cara Menjalankan Project

### 1. Clone atau Download Project

Masuk ke folder project:

```bash
cd Sistem-Perpustakaan
```

---

### 2. Install Dependency

Jalankan:

```bash
composer install
```

---

### 3. Konfigurasi Environment

Salin file environment:

```bash
cp .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
database.default.hostname = 127.0.0.1
database.default.database = perpustakaan
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

---

### 4. Membuat Database

Buat database MySQL dengan nama:

```
perpustakaan
```

Kemudian import file:

```
database/perpustakaan.sql
```

melalui phpMyAdmin.

---

### 5. Jalankan Aplikasi

Gunakan perintah:

```bash
php spark serve
```

Atau:

```bash
php -S localhost:8080 -t public
```

---

### 6. Akses Website

Buka browser:

```
http://localhost:8080/buku
```

---

## Routing

Routing utama aplikasi:

```php
$routes->get('/buku', 'Buku::index');
$routes->get('/buku/tambah', 'Buku::create');
$routes->post('/buku/simpan', 'Buku::store');
$routes->get('/buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('/buku/update/(:num)', 'Buku::update/$1');
$routes->get('/buku/hapus/(:num)', 'Buku::delete/$1');
```

---

## Validasi Form

Validasi yang diterapkan:

- Semua field wajib diisi
- ISBN memiliki batas karakter
- Tahun hanya menerima angka dan tidak boleh melebihi tahun sekarang
- Stok hanya menerima angka
- Stok tidak boleh bernilai negatif
- ISBN tidak boleh duplikat

---

## Controller

Controller utama:

```
app/Controllers/Buku.php
```

Method yang tersedia:

| Method      | Fungsi                  |
| ----------- | ----------------------- |
| index()     | Menampilkan data buku   |
| create()    | Menampilkan form tambah |
| store()     | Menyimpan data buku     |
| edit($id)   | Menampilkan form edit   |
| update($id) | Memperbarui data buku   |
| delete($id) | Menghapus data buku     |

---

## Tampilan

View aplikasi berada pada:

```
app/Views/buku
```

Tampilan dibuat menggunakan Bootstrap dengan desain sederhana dan modern.

---

## Author

Nama:

```
Bagas Aditiya
```

Project:

```
Sistem Manajemen Buku Perpustakaan
```
