# Praktikum 13 Testing, Debugging, Evaluasi Performa, dan Usability

Dokumen ini disusun untuk memenuhi tugas **Praktikum 13 - Testing, Debugging, Evaluasi Performa dan Usability** pada mata kuliah Pemrograman Web. Praktikum ini **melanjutkan aplikasi Lab10Web** (Praktikum 10 sampai 12) dan tidak membangun aplikasi baru. Aplikasi diperiksa kualitasnya lewat pengujian fungsional, debugging, audit performa, dan evaluasi usability. Sebagai bahan optimasi dan objek uji tambahan, ditambahkan fitur **pagination dan pencarian berbasis AJAX** pada daftar barang.

**Identitas Mahasiswa:**
- **Nama:** Gama Daya Laksana
- **NIM:** 312510051
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

> **Cara memakai dokumen ini.** Bagian implementasi (kode pagination dan pencarian) sudah lengkap. Bagian pengujian, pengukuran, dan evaluasi berisi rancangan serta tabel yang **harus diisi dari hasil praktik sendiri**. Sel bertanda `_(isi)_` sengaja dikosongkan. Jangan menulis PASS untuk skenario yang belum diuji, dan jangan menyertakan password, token sesi, atau data pribadi responden (sesuai ketentuan modul).

---

## Deskripsi Aplikasi dan Fitur yang Diuji

Aplikasi **Data Barang** (database `latihan_oop`, tabel `data_barang` dan `users`) dengan fitur:

| Kelompok | Fitur |
|---|---|
| Autentikasi (Praktikum 11) | Registrasi, login, logout, session, role `user` dan `admin` |
| Pengelolaan data (Praktikum 10) | Daftar, tambah, ubah, dan hapus barang, termasuk unggah gambar |
| Routing dan template (Praktikum 10) | Front controller `index.php`, whitelist route, halaman 404 |
| REST API (Praktikum 12) | `api/barang.php` (GET, POST, PUT, PATCH, DELETE) dan halaman demo Fetch |
| Fitur baru (Praktikum 13) | `api/barang-list.php`: pencarian, pagination, dan pilihan jumlah data per halaman |

## Tujuan

1. Menyusun skenario dan test case berdasarkan kebutuhan dan fungsi aplikasi.
2. Melaksanakan pengujian fungsional pada autentikasi, pengelolaan data, dan integrasi API.
3. Mengidentifikasi sumber kesalahan lewat pesan error, log, dan browser developer tools.
4. Memperbaiki kesalahan dan menguji ulang fungsi yang terdampak (*regression testing*).
5. Mengukur indikator performa dasar dan mengidentifikasi peluang optimasi.
6. Mengevaluasi usability melalui observasi tugas pengguna dan merumuskan rekomendasi.

## Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Perangkat | _(isi: tipe laptop, RAM)_ |
| Sistem operasi | Windows _(isi: versi)_ |
| Browser | Google Chrome _(isi: versi, lihat `chrome://version`)_ |
| Web server | Apache 2.4.58 (Win64), OpenSSL 3.1.3 (XAMPP) |
| PHP | 8.2.12 |
| Database | _(isi: MariaDB atau MySQL beserta versinya, terlihat di phpMyAdmin)_ |
| Lokasi pengujian | localhost (`http://localhost/Lab10Web/lab10_php_oop/`) |
| Akun uji | `user@example.com` (role `user`) dan `admin@example.com` (role `admin`). Password tidak dicantumkan |

## Instalasi dan Cara Menjalankan

1. Buka project di `C:\xampp\htdocs\Lab10Web\lab10_php_oop\`. Jangan membuat project baru.
2. Buat branch dari hasil Praktikum 12:
   ```bash
   git checkout praktikum-12
   git checkout -b praktikum-13
   ```
3. Buka **XAMPP Control Panel**, lalu *Start* **Apache** dan **MySQL**.
4. Pastikan database `latihan_oop` dengan tabel `data_barang` dan `users` sudah ada, dan kedua akun uji sudah dibuat lewat halaman registrasi.
5. Buka `http://localhost/Lab10Web/lab10_php_oop/`.

## Struktur Direktori

Struktur Praktikum 10 sampai 12 dipertahankan. Tanda `[BARU]` menunjukkan file baru dan `[UBAH]` menunjukkan file yang diperbarui pada praktikum ini.

```text
Lab10Web/
├── lab10_php_oop/
│   ├── .htaccess
│   ├── config.php
│   ├── index.php
│   ├── api/
│   │   ├── barang.php               (Praktikum 12)
│   │   └── barang-list.php          [BARU] pencarian dan pagination
│   ├── class/
│   │   ├── Database.php             [UBAH] + countBarang(), getBarangPage()
│   │   ├── Form.php, Upload.php, Auth.php
│   ├── module/
│   │   ├── barang/
│   │   │   ├── index.php            [UBAH] daftar barang berbasis AJAX
│   │   │   └── tambah.php, ubah.php, hapus.php, api-demo.php
│   │   ├── auth/, dashboard/, profil/, admin/
│   ├── template/
│   └── assets/
│       ├── css/style.css            [UBAH] gaya pencarian dan pagination
│       ├── img/
│       └── js/
│           ├── barang-api.js        (Praktikum 12)
│           └── barang-list.js       [BARU] Fetch, debounce, pagination
├── screenshots/
└── README.md
```

## Route dan Endpoint yang Relevan

| Alamat | Keterangan | Akses |
|---|---|---|
| `barang/index` | Daftar barang (AJAX, pencarian, pagination) | Publik |
| `api/barang-list.php?q=&page=&per_page=` | JSON daftar barang terpaginasi | Publik (hanya baca) |
| `api/barang.php` | REST API barang (Praktikum 12) | GET publik, tulis perlu login |
| `auth/login`, `auth/register`, `auth/logout` | Autentikasi | Tamu atau POST |
| `dashboard/index`, `profil/index`, `barang/tambah`, `barang/ubah`, `barang/hapus` | Halaman terlindungi | Harus login |
| `admin/kelola` | Kelola user | Role `admin` |

---

## 1. Persiapan Data Uji

Agar pengukuran performa dan pagination bermakna, tabel perlu memuat data yang lebih banyak daripada tiga atau empat barang. Gunakan **data uji yang mudah dihapus** (nama berawalan `Barang Uji`).

Pertama, cadangkan data asli:

```sql
CREATE TABLE data_barang_backup AS SELECT * FROM data_barang;
```

Lalu tambahkan 200 barang uji:

```sql
INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
SELECT
    ELT((n % 3) + 1, 'Komputer', 'Elektronik', 'Hand Phone'),
    CONCAT('Barang Uji ', n),
    NULL,
    100000 + n * 1000,
    150000 + n * 1000,
    n % 50
FROM (
    SELECT a.d + b.d * 10 + c.d * 100 + 1 AS n
    FROM (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a,
         (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b,
         (SELECT 0 d UNION SELECT 1) c
) t
WHERE n <= 200;
```

Setelah semua pengujian selesai, bersihkan:

```sql
DELETE FROM data_barang WHERE nama LIKE 'Barang Uji %';
DROP TABLE data_barang_backup;
```

---

## 2. Praktik A: Menyusun Test Case

Berikut 15 test case (lebih dari 10 yang diminta). Skenario TC-01 sampai TC-10 mengikuti contoh modul dan disesuaikan dengan fitur aplikasi ini. TC-11 sampai TC-15 melengkapi kontrol akses, API, dan keamanan dasar.

| ID | Fitur | Kondisi awal | Langkah dan data uji | Hasil yang diharapkan |
|---|---|---|---|---|
| TC-01 | Login valid | Belum login | Buka `auth/login`, isi email dan password akun uji yang benar | Masuk dan diarahkan ke `dashboard/index`. Sidebar menampilkan nama dan role |
| TC-02 | Login tidak valid | Belum login | Isi email akun uji dan password yang salah | Login ditolak. Pesan "Email atau password tidak sesuai." tampil tanpa membocorkan apakah email terdaftar |
| TC-03 | Akses tanpa sesi | Belum login (jendela Incognito) | Buka `dashboard/index` lewat tab baru | Dialihkan ke login dengan pesan "Silakan login terlebih dahulu." |
| TC-04 | Logout | Sudah login | Klik **Logout**, lalu tekan tombol **Back** browser, lalu muat ulang atau klik menu | Sesi berakhir. Halaman terlindungi tidak dapat dipakai tanpa login (muat ulang mengalihkan ke login) |
| TC-05 | Validasi form | Sudah login | Buka `barang/tambah`, kirim dengan nama berisi spasi saja dan kolom harga kosong (hapus atribut `required` lewat DevTools agar validasi server terlihat) | Pesan validasi tampil dan data tidak tersimpan |
| TC-06 | Create | Sudah login | Tambah barang `Uji Testing 01` (kategori Komputer, harga jual 1000, harga beli 500, stok 1) | Data tersimpan dan terlihat pada daftar, pesan sukses tampil |
| TC-07 | Update | Barang uji ada | Ubah stok `Uji Testing 01` menjadi 7 | Perubahan tersimpan dan tampil di daftar |
| TC-08 | Delete | Barang uji ada | Klik **Hapus** pada `Uji Testing 01`, setujui konfirmasi | Konfirmasi muncul, data tidak lagi tampil, pesan sukses tampil |
| TC-09 | API berhasil | Apache dan MySQL berjalan | Buka `api/barang.php` dan `api/barang.php?id=1` | Status 200, JSON `success: true` berisi `data` |
| TC-10 | API gagal | Apache dan MySQL berjalan | Buka `api/barang.php?id=99999` dan `api/barang.php?id=abc` | Status 404 dan 400 dalam JSON, tanpa detail internal (path, nama tabel, *stack trace*) |
| TC-11 | API tulis tanpa login | Belum login | Kirim POST ke `api/barang.php` (lewat form di `barang/api-demo`) | Status 401 dalam bentuk JSON, bukan redirect HTML |
| TC-12 | Hak akses role | Dua akun uji tersedia | Login sebagai `user`, buka `admin/kelola`. Lalu login sebagai `admin` dan buka lagi | `user` menerima 403, `admin` melihat daftar user |
| TC-13 | Route tidak terdaftar | Aplikasi berjalan | Buka `admin/rahasia` | Halaman 404 dari aplikasi |
| TC-14 | Hapus lewat URL | Sudah login | Buka `barang/hapus?id=1` langsung di kolom alamat | Data tidak terhapus, muncul pesan bahwa penghapusan hanya lewat tombol |
| TC-15 | Registrasi email ganda | Akun uji sudah ada | Daftar ulang dengan email yang sama | Pesan "Email sudah terdaftar." dan tidak ada baris ganda |

> Jika suatu fitur tidak ada pada proyek, tandai "tidak relevan" beserta alasannya. Jangan memberi status PASS untuk fitur yang tidak diuji.

---

## 3. Praktik B: Menjalankan Pengujian Fungsional

**Aturan pelaksanaan:**
1. Login dengan akun uji dan gunakan data uji yang dapat dipulihkan.
2. Jalankan test case berurutan. Catat hasil aktual, status, bukti, dan waktu pelaksanaan.
3. Saat gagal, **jangan langsung mengubah kode**. Catat langkah pemicu dan pesan error terlebih dahulu.
4. Setelah perbaikan, ulangi test case yang gagal dan test case lain yang mungkin terdampak (*regression testing*).

**Tabel hasil pengujian** (isi saat praktik):

| ID | Waktu | Hasil aktual | Status | Bukti dan catatan |
|---|---|---|---|---|
| TC-01 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-01.png` |
| TC-02 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-02.png` |
| TC-03 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-03.png` |
| TC-04 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-04.png` |
| TC-05 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-05.png` |
| TC-06 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-06.png` |
| TC-07 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-07.png` |
| TC-08 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-08.png` |
| TC-09 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-09.png` |
| TC-10 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-10.png` |
| TC-11 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-11.png` |
| TC-12 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-12.png` |
| TC-13 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-13.png` |
| TC-14 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-14.png` |
| TC-15 | _(isi)_ | _(isi)_ | PASS / FAIL | `screenshots/tc-15.png` |

**Ringkasan:** jumlah PASS `_(isi)_`, FAIL `_(isi)_`, tidak relevan `_(isi)_`.

---

## 4. Praktik C: Debugging

### 4.1 Memeriksa Console dan Network

1. Buka halaman yang bermasalah, tekan **F12**, lalu pilih tab **Console** dan ulangi tindakan. Perhatikan error JavaScript, file yang gagal dimuat, dan peringatan.
2. Pilih tab **Network**, aktifkan **Preserve log**, lalu ulangi tindakan.
3. Periksa request yang gagal: URL, method, status, payload, response, dan durasi.
4. Untuk endpoint API, pastikan responsnya benar-benar JSON dan bukan halaman HTML atau redirect.

| Gejala | Pemeriksaan awal pada aplikasi ini |
|---|---|
| 404 Not Found | URL, route di whitelist `index.php`, nama file, `RewriteBase` |
| 401 Unauthorized | Status login, `$_SESSION['user']`, cookie session (satu alamat `localhost`) |
| 403 Forbidden | Role pengguna atau token CSRF |
| 500 Internal Server Error | `C:\xampp\apache\logs\error.log`, query, koneksi database |
| JSON parse error (`Unexpected token '<'`) | Response mentah: ada warning PHP atau HTML sebelum JSON |
| CORS error | Tidak relevan di sini karena frontend dan API satu *origin* |

### 4.2 Memeriksa Log PHP

Aktifkan pencatatan error hanya di lingkungan pengembangan. Cara yang disarankan adalah mengubah `C:\xampp\php\php.ini` (lalu *restart* Apache):

```ini
display_errors = On
log_errors = On
error_reporting = E_ALL
```

Atau, sementara, di bagian paling atas `index.php`:

```php
ini_set('display_errors', '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);
```

Log ada di `C:\xampp\apache\logs\error.log` (dan `C:\xampp\php\logs\php_error_log` bila ada). **Catatan:** `display_errors` yang menyala membuat warning PHP tercetak di dalam respons API dan merusak JSON. Setelah debugging selesai, **matikan** `display_errors` dan pertahankan pencatatan log.

### 4.3 Teknik dan Format Catatan Debugging

Teknik: **reproduksi**, **isolasi** (browser, route, PHP, database, atau API), **inspeksi**, **hipotesis**, **perbaikan** terkecil yang relevan, lalu **verifikasi** dengan menjalankan ulang test case awal dan regression test.

Gunakan format ini untuk setiap temuan:

| Bagian | Isi |
|---|---|
| ID temuan | F-0x |
| Gejala | _(apa yang terlihat)_ |
| Langkah reproduksi | _(langkah yang memicu)_ |
| Isolasi dan inspeksi | _(di mana sumbernya, bukti Console, Network, atau log)_ |
| Penyebab | _(hipotesis yang terbukti)_ |
| Perbaikan | _(file dan perubahan)_ |
| Pengujian ulang dan regression | _(test case yang dijalankan ulang beserta hasilnya)_ |

### 4.4 Kandidat Temuan untuk Diverifikasi

Modul meminta minimal dua temuan. Jika aplikasi tidak menunjukkan error saat diuji, boleh memakai **risiko atau peluang perbaikan yang dapat dibuktikan**. Daftar berikut berasal dari pembacaan kode proyek. Tiap butir hanya boleh ditulis sebagai temuan **setelah Anda buktikan sendiri** pada aplikasi Anda.

| ID | Jenis | Dugaan | Cara membuktikan | Perbaikan yang disarankan |
|---|---|---|---|---|
| F-01 | Performa | Daftar barang memuat seluruh data sekaligus dan gambar asli tanpa dikompres | Network: jumlah request dan *transferred size* dengan 200 data uji | Pagination (bagian 7) dan kompres atau perkecil gambar |
| F-02 | Keandalan | Kegagalan query baca tidak diteruskan: `fetchAll()` mengembalikan array kosong, sehingga API menjawab **200 dengan data kosong** padahal seharusnya 500 | `RENAME TABLE data_barang TO data_barang_x;`, buka `api/barang.php`, amati status. Kembalikan nama tabel | Lihat perbaikan F-02 di bawah |
| F-03 | Validasi | Harga jual boleh lebih kecil dari harga beli | Tambah barang dengan harga jual 1000 dan harga beli 5000 | Validasi aturan bisnis (atau peringatan) di `tambah.php`, `ubah.php`, dan API |
| F-04 | Keamanan | Login tanpa pembatasan percobaan (rentan tebakan password) | Coba password salah berulang kali, amati tidak ada penundaan atau pemblokiran | Batasi percobaan login per sesi atau IP |
| F-05 | Usability | Barang tanpa gambar menampilkan sel kosong tanpa penjelasan | Lihat baris barang tanpa gambar | Tampilkan teks pengganti "Tidak ada gambar" |
| F-06 | Keamanan | Halaman terlindungi dapat tampil dari cache saat tombol **Back** ditekan setelah logout | TC-04, amati apakah halaman lama tampil | Kirim header `Cache-Control: no-store` pada halaman terlindungi |

**Perbaikan F-02** (perubahan terkecil, hanya pada operasi baca). Di `class/Database.php`, ubah `fetchAll()`:

```php
public function fetchAll($sql, $types = "", $params = [])
{
    $stmt = $this->run($sql, $types, $params);
    if ($stmt === false) {
        // Sebelumnya: return [];  (kegagalan query tersembunyi)
        throw new RuntimeException("Query gagal dijalankan.");
    }
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}
```

Dengan perubahan ini, API menjawab **500 dengan pesan umum** (lewat blok `catch` yang sudah ada) dan halaman web menampilkan "Terjadi kesalahan pada aplikasi". Operasi tulis (`execute()`) tidak diubah. **Regression yang harus dijalankan ulang:** TC-01, TC-06 sampai TC-10, TC-15, dan AJ-01 sampai AJ-08.

**Perbaikan F-05** (opsional), di `barang-list.js` pada bagian pembuatan sel gambar:

```js
if (barang.gambar) {
    /* ... kode gambar ... */
} else {
    sel.textContent = 'Tidak ada gambar';
}
```

**Perbaikan F-06** (opsional), di `index.php` sebelum `include header.php`, hanya untuk route terlindungi:

```php
if (in_array($routeKey, $protectedRoutes, true)) {
    header('Cache-Control: no-store');
}
```

**Catatan temuan yang saya dokumentasikan** (isi sesuai pilihan Anda, minimal dua):

| ID | Gejala | Penyebab | Perbaikan | Hasil pengujian ulang |
|---|---|---|---|---|
| F-_(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| F-_(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |

---

## 5. Praktik D: Audit Performa (Sebelum Optimasi)

> **Lakukan bagian ini sebelum menerapkan pagination.** Di titik ini `barang/index` masih versi server-rendered yang memuat semua data. Setelah selesai, buat *commit* (`git commit -m "Titik awal Praktikum 13"`) agar versi "sebelum" tetap tersimpan.

**Kondisi pengukuran (harus sama untuk semua halaman dan untuk sebelum-sesudah):** jendela Incognito tanpa ekstensi, Chrome yang sama, mode desktop, jaringan localhost tanpa *throttling*, *cache* dinonaktifkan (**Disable cache** di tab Network), dan jumlah data uji yang sama (200 barang).

**Langkah:**
1. Pilih dua halaman publik: **halaman 1** `auth/login` dan **halaman 2** `barang/index`.
2. Buka DevTools, tab **Network**, lalu muat ulang (Ctrl + R). Catat jumlah request, *transferred size* (ringkasan di bagian bawah), resource terbesar, dan request terlama.
3. Buka panel **Lighthouse**, pilih **Navigation**, **Desktop**, kategori **Performance**, lalu **Analyze page load**. Catat skor dan catatan kondisi.

**Tabel hasil sebelum optimasi:**

| Indikator | Halaman 1: `auth/login` | Halaman 2: `barang/index` | Catatan |
|---|---|---|---|
| Jumlah request | _(isi)_ | _(isi)_ | |
| Transferred size | _(isi)_ | _(isi)_ | |
| Resource paling besar | _(isi)_ | _(isi)_ | |
| Request paling lambat | _(isi)_ | _(isi)_ | |
| Skor Performance Lighthouse | _(isi)_ | _(isi)_ | Catat kondisi audit |
| Temuan utama | _(isi)_ | _(isi)_ | |

Bukti: `screenshots/perf-login-sebelum-network.png`, `screenshots/perf-login-sebelum-lighthouse.png`, `screenshots/perf-daftar-sebelum-network.png`, `screenshots/perf-daftar-sebelum-lighthouse.png`.

**Peluang optimasi** (pilih minimal dua yang masuk akal): pagination untuk daftar besar, *lazy loading* gambar, kompres dan perkecil gambar, tidak memuat file yang tidak dipakai, ambil hanya kolom yang dibutuhkan, dan cache aset statis.

**Optimasi yang dipilih:** (1) pagination dan (2) *lazy loading* gambar, diterapkan pada bagian 7. Rekomendasi tambahan yang tidak diterapkan: kompres gambar produk.

---

## 6. Fitur Tambahan: Pagination dan Pencarian Berbasis AJAX

Daftar barang diubah agar mengambil data lewat Fetch dari `api/barang-list.php`, dengan pencarian, pagination, dan pilihan jumlah data per halaman. Contoh modul memakai entitas `artikel`; di sini diterapkan pada `barang` (tabel `data_barang`).

### 6.1 Konsep

- **Pagination** membatasi jumlah record dalam satu respons. SQL memakai `LIMIT jumlah OFFSET posisi_awal`, dengan `posisi_awal = (halaman - 1) x jumlah_per_halaman`.
- **AJAX (Fetch API)** meminta data ke server tanpa memuat ulang halaman. Browser mengirim kata kunci, nomor halaman, dan jumlah data. Server menjalankan query lalu membalas JSON berisi data dan informasi pagination.
- **Debounce** menunda pengiriman request sampai pengguna berhenti mengetik (350 ms), sehingga tidak ada request berlebihan.

**Alur:** halaman dibuka, JavaScript meminta halaman 1. Pengguna mengetik, JavaScript menunggu jeda lalu mengirim request. Endpoint memvalidasi parameter, menghitung total data cocok, mengambil data halaman itu, dan membalas JSON. JavaScript memperbarui daftar dan navigasi. **Saat kata kunci berubah, halaman dikembalikan ke 1.**

### 6.2 Menambah Method pada `Database`

Tambahkan sebelum kurung kurawal penutup class pada `class/Database.php`. Kata kunci pencarian, `LIMIT`, dan `OFFSET` semuanya dikirim sebagai parameter *prepared statement*.

```php
/** Jumlah barang yang cocok dengan pola LIKE (nama atau kategori). */
public function countBarang($like)
{
    $row = $this->fetchOne(
        "SELECT COUNT(*) AS total FROM data_barang WHERE nama LIKE ? OR kategori LIKE ?",
        "ss", [$like, $like]
    );
    return $row ? (int)$row["total"] : 0;
}

/** Satu halaman data barang yang cocok dengan pola LIKE. */
public function getBarangPage($like, $limit, $offset)
{
    return $this->fetchAll(
        "SELECT * FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?
         ORDER BY id_barang DESC
         LIMIT ? OFFSET ?",
        "ssii", [$like, $like, $limit, $offset]
    );
}
```

### 6.3 Endpoint `api/barang-list.php`

Aturan yang diterapkan di server:
- Hanya method `GET` (selain itu **405**).
- `q` harus string dan dipotong 50 karakter.
- `per_page` hanya boleh `5`, `10`, atau `20` (nilai lain menjadi `10`).
- `page` harus bilangan bulat positif (nilai tidak valid menjadi `1`). Halaman di luar rentang **dipaksa ke halaman terakhir**.
- Karakter khusus `LIKE` (`%`, `_`, `\`) di-*escape* agar dianggap teks biasa.
- Endpoint ini publik karena hanya membaca data yang memang tampil di halaman publik. Jika daftar nanti wajib login, tambahkan pemeriksaan `$_SESSION['user']` sebelum query.

```php
<?php
/**
 * Daftar barang dengan pencarian dan pagination.
 * GET api/barang-list.php?q=<kata kunci>&page=<n>&per_page=<5|10|20>
 */
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function kirimJson($status, $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function formatBarang($row)
{
    return [
        'id_barang'  => (int)$row['id_barang'],
        'nama'       => $row['nama'],
        'kategori'   => $row['kategori'],
        'gambar'     => $row['gambar'],
        'harga_beli' => (float)$row['harga_beli'],
        'harga_jual' => (float)$row['harga_jual'],
        'stok'       => (int)$row['stok']
    ];
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirimJson(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

$perPageValid = [5, 10, 20];

try {
    // Kata kunci: harus string, dipotong maksimal 50 karakter
    $keyword = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
    $keyword = mb_substr($keyword, 0, 50);

    // Jumlah data per halaman: hanya nilai dari whitelist
    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    if (!in_array($perPage, $perPageValid, true)) {
        $perPage = 10;
    }

    // Nomor halaman: bilangan bulat positif
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;

    // %, _ dan \ dianggap teks biasa, bukan karakter khusus LIKE
    $like = '%' . addcslashes($keyword, '\\%_') . '%';

    $db         = new Database();
    $total      = $db->countBarang($like);
    $totalPages = (int)ceil($total / $perPage);

    // Halaman di luar rentang dipaksa ke halaman terakhir
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $items = [];
    if ($total > 0) {
        $items = array_map('formatBarang', $db->getBarangPage($like, $perPage, $offset));
    }

    kirimJson(200, [
        'success'    => true,
        'data'       => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'total_pages'  => $totalPages
        ]
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirimJson(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
```

**Contoh respons (200):**

```json
{
  "success": true,
  "data": [
    { "id_barang": 204, "nama": "Barang Uji 200", "kategori": "Hand Phone",
      "gambar": null, "harga_beli": 300000.0, "harga_jual": 350000.0, "stok": 0 }
  ],
  "pagination": { "current_page": 1, "per_page": 10, "total": 204, "total_pages": 21 }
}
```

### 6.4 Halaman Daftar: `module/barang/index.php`

Ganti seluruh isi file dengan versi berikut. Server hanya menyiapkan kerangka dan atribut `data-*` (alamat API, alamat dasar, token CSRF, status login). Isi daftar dibuat oleh JavaScript.

```php
<?php $login = Auth::check(); ?>
<h2>Data Barang</h2>

<?php if ($login): ?>
    <p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>
<?php else: ?>
    <p><a href="<?= BASE_URL ?>auth/login">Login</a> untuk menambah, mengubah, atau menghapus data.</p>
<?php endif; ?>

<div id="app-daftar"
     data-api="<?= e(BASE_URL) ?>api/barang-list.php"
     data-base="<?= e(BASE_URL) ?>"
     data-csrf="<?= e(Form::token()) ?>"
     data-login="<?= $login ? '1' : '0' ?>">

    <div class="alat-cari">
        <label for="keyword">Cari barang</label>
        <input type="search" id="keyword" maxlength="50" autocomplete="off"
               placeholder="Ketik nama atau kategori...">

        <label for="per-page">Tampilkan</label>
        <select id="per-page">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
        </select>
        <span>data per halaman</span>
    </div>

    <p id="status" aria-live="polite"></p>
    <div id="daftar-barang"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
    <noscript><p>Aktifkan JavaScript untuk menampilkan daftar barang.</p></noscript>
</div>

<script src="<?= BASE_URL ?>assets/js/barang-list.js" defer></script>
```

### 6.5 JavaScript: `assets/js/barang-list.js`

Poin penting kode ini:
- **Debounce 350 ms** pada kolom pencarian, dan setiap kata kunci baru memuat **halaman 1**.
- Kata kunci **tetap di kolom** saat berpindah halaman.
- `textContent` dan `createElement` dipakai (tanpa `innerHTML`), sehingga teks dari server tidak pernah dijalankan sebagai HTML.
- Penghitung `requestTerakhir` mencegah respons lama menimpa respons yang lebih baru saat mengetik cepat.
- Pagination bernomor dengan jendela dua halaman di kiri dan kanan halaman aktif.
- Gambar memakai `loading="lazy"` dan ukuran tetap (optimasi performa).
- Tombol **Hapus** membuat form POST dengan token CSRF, sama seperti versi server-rendered sebelumnya.

```js
(function () {
    'use strict';

    const app = document.getElementById('app-daftar');
    if (!app) return;

    const API   = app.dataset.api;
    const BASE  = app.dataset.base;
    const CSRF  = app.dataset.csrf;
    const LOGIN = app.dataset.login === '1';

    const keywordInput        = document.getElementById('keyword');
    const perPageSelect       = document.getElementById('per-page');
    const listContainer       = document.getElementById('daftar-barang');
    const paginationContainer = document.getElementById('pagination');
    const statusElement       = document.getElementById('status');

    let currentPage     = 1;
    let debounceTimer   = null;
    let requestTerakhir = 0;   // mencegah respons lama menimpa respons baru

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function inputTersembunyi(nama, nilai) {
        const el = document.createElement('input');
        el.type  = 'hidden';
        el.name  = nama;
        el.value = nilai;
        return el;
    }

    function buatFormHapus(barang) {
        const form = document.createElement('form');
        form.method = 'post';
        form.action = BASE + 'barang/hapus';
        form.className = 'inline';
        form.addEventListener('submit', function (event) {
            if (!confirm('Hapus barang "' + barang.nama + '"?')) {
                event.preventDefault();
            }
        });

        const tombol = document.createElement('button');
        tombol.type = 'submit';
        tombol.textContent = 'Hapus';

        form.append(inputTersembunyi('csrf', CSRF), inputTersembunyi('id', barang.id_barang), tombol);
        return form;
    }

    function renderBarang(items) {
        listContainer.replaceChildren();

        if (items.length === 0) {
            listContainer.textContent = 'Data tidak ditemukan.';
            return;
        }

        const tabel  = document.createElement('table');
        const kepala = tabel.createTHead().insertRow();
        const kolom  = ['Gambar', 'Nama Barang', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok'];
        if (LOGIN) kolom.push('Aksi');

        kolom.forEach(function (teks) {
            const th = document.createElement('th');
            th.textContent = teks;
            kepala.appendChild(th);
        });

        const badan = tabel.createTBody();
        items.forEach(function (barang) {
            const baris = badan.insertRow();

            const sel = baris.insertCell();
            if (barang.gambar) {
                const img    = document.createElement('img');
                const berkas = String(barang.gambar).split('/').pop();
                img.src     = BASE + 'assets/img/' + encodeURIComponent(berkas);
                img.alt     = barang.nama;
                img.loading = 'lazy';
                img.width   = 80;
                img.height  = 80;
                sel.appendChild(img);
            }

            baris.insertCell().textContent = barang.nama;       // textContent: aman dari XSS
            baris.insertCell().textContent = barang.kategori;
            baris.insertCell().textContent = formatRupiah(barang.harga_beli);
            baris.insertCell().textContent = formatRupiah(barang.harga_jual);
            baris.insertCell().textContent = barang.stok;

            if (LOGIN) {
                const aksi  = baris.insertCell();
                const ubah  = document.createElement('a');
                ubah.href        = BASE + 'barang/ubah?id=' + encodeURIComponent(barang.id_barang);
                ubah.textContent = 'Ubah';
                aksi.append(ubah, ' ', buatFormHapus(barang));
            }
        });

        listContainer.appendChild(tabel);
    }

    function tombolHalaman(label, halaman, nonaktif, aktif) {
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.textContent = label;
        tombol.disabled = nonaktif;
        if (aktif) tombol.setAttribute('aria-current', 'page');
        tombol.addEventListener('click', function () { loadBarang(halaman); });
        return tombol;
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();
        if (info.total_pages <= 1) return;

        paginationContainer.appendChild(
            tombolHalaman('Sebelumnya', info.current_page - 1, info.current_page <= 1, false)
        );

        const awal  = Math.max(1, info.current_page - 2);
        const akhir = Math.min(info.total_pages, info.current_page + 2);
        for (let i = awal; i <= akhir; i++) {
            paginationContainer.appendChild(tombolHalaman(String(i), i, false, i === info.current_page));
        }

        paginationContainer.appendChild(
            tombolHalaman('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages, false)
        );

        const label = document.createElement('span');
        label.textContent = ' Halaman ' + info.current_page + ' dari ' + info.total_pages;
        paginationContainer.appendChild(label);
    }

    async function loadBarang(page) {
        currentPage = page || 1;
        const saya  = ++requestTerakhir;
        const kata  = keywordInput.value.trim();

        statusElement.textContent = 'Memuat data...';

        const params = new URLSearchParams({
            q: kata,
            page: String(currentPage),
            per_page: perPageSelect.value
        });

        try {
            const response = await fetch(API + '?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            const hasil = await response.json();
            if (saya !== requestTerakhir) return;   // sudah ada request yang lebih baru
            if (!hasil.success) {
                throw new Error(hasil.message || 'Permintaan gagal');
            }

            currentPage = hasil.pagination.current_page;   // server memaksa ke rentang valid
            renderBarang(hasil.data);
            renderPagination(hasil.pagination);
            statusElement.textContent = hasil.pagination.total + ' data ditemukan'
                + (kata !== '' ? ' untuk "' + kata + '"' : '') + '.';
        } catch (error) {
            if (saya !== requestTerakhir) return;
            listContainer.textContent = 'Data gagal dimuat.';
            paginationContainer.replaceChildren();
            statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
            console.error(error);
        }
    }

    // Debounce: request dikirim setelah pengguna berhenti mengetik 350 ms
    keywordInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            loadBarang(1);   // kata kunci baru selalu dimulai dari halaman pertama
        }, 350);
    });

    perPageSelect.addEventListener('change', function () {
        loadBarang(1);
    });

    // Muat data awal
    loadBarang(1);
})();
```

### 6.6 Tambahan CSS (`assets/css/style.css`)

ID `daftar-barang` sama dengan halaman demo API, sehingga gaya tabel dari Praktikum 12 ikut berlaku. Tambahkan di bagian bawah file:

```css
/* ===== Pencarian dan pagination ===== */
input[type="search"] {
    font-family: inherit; font-size: 16px; color: #000;
    border: 1px solid #000; padding: 4px 6px; background: #fff;
}
.alat-cari {
    display: flex; flex-wrap: wrap; align-items: center;
    gap: 8px 12px; margin-bottom: 8px;
}
.alat-cari input[type="search"] { flex: 1 1 240px; min-width: 200px; max-width: 360px; }
#status { margin: 8px 0; font-size: 14px; }
form.inline { display: inline; }

#pagination { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 12px; }
#pagination button[aria-current="page"] { font-weight: bold; border-width: 2px; background: #eee; }
#pagination button:disabled { color: #777; border-color: #777; cursor: not-allowed; }
```

---

## 7. Audit Performa (Sesudah Optimasi) dan Perbandingan

Ulangi **persis** langkah dan kondisi pada bagian 5 untuk halaman 2 (`barang/index`), dengan jumlah data uji yang sama.

| Indikator (`barang/index`) | Sebelum | Sesudah | Selisih | Catatan |
|---|---|---|---|---|
| Jumlah request | _(isi)_ | _(isi)_ | _(isi)_ | |
| Transferred size | _(isi)_ | _(isi)_ | _(isi)_ | |
| Ukuran respons data (HTML atau JSON) | _(isi)_ | _(isi)_ | _(isi)_ | |
| Waktu muat (*Load* atau *Finish*) | _(isi)_ | _(isi)_ | _(isi)_ | |
| Skor Performance Lighthouse | _(isi)_ | _(isi)_ | _(isi)_ | Kondisi audit sama |

Bukti: `screenshots/perf-daftar-sesudah-network.png`, `screenshots/perf-daftar-sesudah-lighthouse.png`.

**Cara membaca hasil:** jangan membandingkan hasil dari kondisi berbeda. Perubahan kecil pada skor Lighthouse bisa disebabkan variasi pengukuran, jadi jalankan lebih dari sekali dan catat nilai tengahnya. Nilai audit bukan satu-satunya ukuran kualitas, dan perlu dibaca bersama konteks perangkat, jaringan, dan karakteristik aplikasi.

---

## 8. Pengujian Fitur Pagination dan Pencarian AJAX

| ID | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| AJ-01 | Halaman pertama | Buka `barang/index` | Maksimal 10 data tampil, status "N data ditemukan.", navigasi "Halaman 1 dari X" |
| AJ-02 | Halaman berikutnya | Klik **Berikutnya** | Data berganti ke halaman selanjutnya tanpa reload penuh |
| AJ-03 | Halaman sebelumnya | Klik **Sebelumnya** | Kembali ke halaman sebelumnya |
| AJ-04 | Pencarian cocok | Ketik `Uji 15` | Hanya data yang cocok tampil, jumlah di status sesuai |
| AJ-05 | Pencarian tidak cocok | Ketik `zzzqqq` | Pesan "Data tidak ditemukan." tampil, navigasi hilang |
| AJ-06 | Cari saat di halaman akhir | Pindah ke halaman terakhir, lalu ubah kata kunci | Hasil dimulai dari halaman 1 |
| AJ-07 | Input kosong | Hapus kata kunci | Seluruh data tampil kembali dengan pagination |
| AJ-08 | Request gagal | Stop MySQL (atau salah alamat API), lalu muat halaman | "Data gagal dimuat." dan "Terjadi kesalahan saat mengambil data." tampil, aplikasi tidak *crash* |
| AJ-09 | Kata kunci khusus | Ketik `%`, `_`, `'`, `"`, `\`, dan `<script>alert(1)</script>` | Tidak ada error SQL dan tidak ada *alert*. `%` dan `_` dicari sebagai teks biasa (hasil "Data tidak ditemukan." bila tidak ada) |
| AJ-10 | Halaman di luar rentang | Buka `api/barang-list.php?page=9999`, lalu `page=0`, `page=-1`, `page=abc` | `page=9999` menghasilkan halaman terakhir, nilai tidak valid menghasilkan halaman 1, status tetap 200 |
| AJ-11 | Jumlah per halaman | Pilih 5 dan 20, lalu buka `api/barang-list.php?per_page=1000` | 5 dan 20 berlaku. Nilai tidak valid kembali ke 10 |
| AJ-12 | Keamanan tampilan | Tambah barang bernama `<b>uji</b>`, lalu cari dan tampilkan | Tampil sebagai teks `<b>uji</b>`, tidak tebal dan tidak dijalankan |
| AJ-13 | Debounce | Ketik `laptop` dengan cepat, amati tab Network | Hanya satu request (bukan satu per huruf) dengan `q=laptop` |

**Pemeriksaan Developer Tools:**
- Tab **Network**: pastikan setiap pencarian mengirim request ke `barang-list.php` dengan `q` dan `page` yang sesuai.
- Periksa status dan response: respons berhasil berisi `success`, `data`, dan `pagination`.
- Tab **Console**: tidak boleh ada error JavaScript.

**Hasil pengujian AJ** (isi saat praktik):

| ID | Hasil aktual | Status | Bukti |
|---|---|---|---|
| AJ-01 | _(isi)_ | PASS / FAIL | `screenshots/aj-01.png` |
| AJ-02 | _(isi)_ | PASS / FAIL | `screenshots/aj-02.png` |
| AJ-03 | _(isi)_ | PASS / FAIL | `screenshots/aj-03.png` |
| AJ-04 | _(isi)_ | PASS / FAIL | `screenshots/aj-04.png` |
| AJ-05 | _(isi)_ | PASS / FAIL | `screenshots/aj-05.png` |
| AJ-06 | _(isi)_ | PASS / FAIL | `screenshots/aj-06.png` |
| AJ-07 | _(isi)_ | PASS / FAIL | `screenshots/aj-07.png` |
| AJ-08 | _(isi)_ | PASS / FAIL | `screenshots/aj-08.png` |
| AJ-09 | _(isi)_ | PASS / FAIL | `screenshots/aj-09.png` |
| AJ-10 | _(isi)_ | PASS / FAIL | `screenshots/aj-10.png` |
| AJ-11 | _(isi)_ | PASS / FAIL | `screenshots/aj-11.png` |
| AJ-12 | _(isi)_ | PASS / FAIL | `screenshots/aj-12.png` |
| AJ-13 | _(isi)_ | PASS / FAIL | `screenshots/aj-13.png` |

### Penjelasan Cara Kerja pada Implementasi

- **LIMIT dan OFFSET:** `getBarangPage()` memakai `LIMIT ? OFFSET ?`. Offset dihitung `(halaman - 1) x per_page`. Misalnya halaman 3 dengan 10 data per halaman berarti `OFFSET 20`, sehingga record ke-21 sampai ke-30 diambil. Total data dihitung lebih dulu dengan `COUNT(*)` untuk menentukan jumlah halaman.
- **Fetch API:** `loadBarang()` memanggil `fetch()` ke `api/barang-list.php` dengan query string `q`, `page`, dan `per_page`. Status HTTP diperiksa (`response.ok`) sebelum `response.json()` dipakai, lalu daftar dan navigasi dibuat ulang tanpa reload.
- **Debounce:** setiap ketikan membatalkan pewaktu sebelumnya (`clearTimeout`) dan memasang yang baru 350 ms. Request hanya terkirim bila pengguna berhenti mengetik selama jeda itu.

---

## 9. Praktik E: Evaluasi Usability

**Responden:** minimal tiga orang (teman sekelas boleh), diberi kode **R1, R2, R3**. Jangan menuliskan nama asli. Siapkan akun uji khusus responden dan data uji. Minta responden menjalankan tugas **tanpa petunjuk langkah demi langkah** dan jangan mengarahkan selama pengujian, kecuali untuk alasan keselamatan atau etika. Waktu dihitung sejak tugas dimulai sampai selesai. Jika gagal, catat titik kebingungan dan jenis bantuan yang diminta.

**Skenario tugas:**

| Kode | Skenario untuk responden | Kriteria berhasil |
|---|---|---|
| U-01 | Masuk ke aplikasi menggunakan akun yang diberikan | Responden berhasil login tanpa bantuan |
| U-02 | Temukan menu untuk melihat daftar barang | Responden menemukan halaman daftar |
| U-03 | Tambahkan satu barang contoh melalui form | Responden menyimpan data dengan benar |
| U-04 | Ubah barang yang baru dibuat | Responden menemukan fungsi ubah dan menyimpan perubahan |
| U-05 | Keluar dari aplikasi | Responden berhasil logout |

**Catatan observasi** (isi saat praktik):

| Responden | Tugas | Berhasil? (Ya/Tidak) | Waktu (detik) | Kesalahan dan komentar |
|---|---|---|---|---|
| R1 | U-01 | _(isi)_ | _(isi)_ | _(isi)_ |
| R1 | U-02 | _(isi)_ | _(isi)_ | _(isi)_ |
| R1 | U-03 | _(isi)_ | _(isi)_ | _(isi)_ |
| R1 | U-04 | _(isi)_ | _(isi)_ | _(isi)_ |
| R1 | U-05 | _(isi)_ | _(isi)_ | _(isi)_ |
| R2 | U-01 sampai U-05 | _(isi satu baris per tugas seperti R1)_ | | |
| R3 | U-01 sampai U-05 | _(isi satu baris per tugas seperti R1)_ | | |

**Kuesioner persepsi sederhana.** Skala 1 sampai 5 (1 = sangat tidak setuju, 5 = sangat setuju). Ini instrumen evaluasi kelas sederhana, bukan pengukuran SUS standar.

| No | Pernyataan | R1 | R2 | R3 | Rata-rata |
|---|---|---|---|---|---|
| 1 | Saya dapat memahami struktur navigasi aplikasi | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| 2 | Label menu dan tombol mudah dipahami | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| 3 | Formulir mudah diisi dan memberikan umpan balik yang jelas | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| 4 | Saya dapat menyelesaikan tugas tanpa banyak bantuan | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| 5 | Tampilan aplikasi konsisten pada halaman yang saya gunakan | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| 6 | Saya merasa nyaman menggunakan aplikasi ini | _(isi)_ | _(isi)_ | _(isi)_ | _(isi)_ |
| | **Rata-rata keseluruhan** | | | | _(isi)_ |

**Ringkasan:** jumlah responden `3`, skala `1 sampai 5`, tingkat keberhasilan tugas `_(isi)_` dari 15 percobaan, rata-rata waktu per tugas `_(isi)_` detik. Hasil dari tiga responden tidak mewakili seluruh populasi pengguna, sehingga hanya dipakai sebagai masukan perbaikan.

---

## 10. Analisis dan Rekomendasi

Susun temuan berdasarkan hasil testing, debugging, audit performa, dan observasi usability. Prioritaskan masalah yang menghambat tugas utama, menyebabkan data salah atau hilang, atau berpotensi menimbulkan risiko keamanan.

| No | Temuan | Dampak bagi pengguna | Prioritas | Rekomendasi dan perbaikan |
|---|---|---|---|---|
| 1 | _(isi dari hasil)_ | _(isi)_ | Tinggi / Sedang / Rendah | _(isi)_ |
| 2 | _(isi dari hasil)_ | _(isi)_ | Tinggi / Sedang / Rendah | _(isi)_ |
| 3 | _(isi dari hasil)_ | _(isi)_ | Tinggi / Sedang / Rendah | _(isi)_ |

## 11. Kesimpulan

_(Tulis setelah semua data terkumpul. Kesimpulan harus sesuai data, misalnya: jumlah test case PASS dan FAIL, temuan yang diperbaiki beserta hasil pengujian ulangnya, perubahan hasil performa sebelum dan sesudah optimasi, tingkat keberhasilan tugas usability, dan daftar rekomendasi yang belum dikerjakan.)_

---

## 12. Catatan Keamanan dan Kualitas

- Kata kunci, `LIMIT`, dan `OFFSET` memakai *prepared statement*, tidak pernah digabung ke string SQL.
- Nomor halaman dan jumlah per halaman divalidasi di server (whitelist `5`, `10`, `20`), tidak mempercayai nilai dari browser.
- Karakter khusus `LIKE` di-*escape* agar kata kunci `%` atau `_` tidak menjadi *wildcard*.
- Teks dari respons dimasukkan ke DOM dengan `textContent`, bukan `innerHTML`.
- Respons API selalu JSON dengan status HTTP yang konsisten, termasuk saat error. Detail error hanya masuk log.
- Tidak ada password, token sesi, atau data sensitif pada parameter URL.
- Operasi hapus tetap memakai POST dan token CSRF.

---

## 13. Pertanyaan Refleksi

1. **Fungsional vs nonfungsional.** Pengujian fungsional memeriksa apakah fitur menghasilkan keluaran yang benar, misalnya login valid masuk ke dashboard atau barang yang ditambah muncul di daftar. Pengujian nonfungsional memeriksa karakteristik seperti performa, kompatibilitas, aksesibilitas, dan kemudahan penggunaan, misalnya berapa lama `barang/index` dimuat dengan 200 data.
2. **Hasil yang diharapkan dan hasil aktual.** Hasil yang diharapkan menjadi tolok ukur objektif yang ditentukan sebelum pengujian. Hasil aktual adalah apa yang benar-benar terjadi. Selisih keduanya menentukan PASS atau FAIL, dan tanpa hasil yang diharapkan, status itu tidak dapat dinilai.
3. **Membedakan sumber masalah.** Error di Console menunjuk ke *frontend*. Tab Network menunjukkan status dan isi respons: status 4xx atau 5xx dan pesan di log PHP menunjuk ke *backend*. Membuka endpoint langsung di browser memisahkan API dari frontend (jika JSON benar, masalah ada di frontend). Pesan query atau tabel yang tidak ada di log, atau data yang salah di phpMyAdmin, menunjuk ke *database*.
4. **Mengapa detail error tidak ditampilkan.** Detail seperti path file, nama tabel dan kolom, atau kredensial membantu penyerang memetakan sistem, sedangkan pengguna biasa tidak memerlukannya. Detail dicatat ke log, dan pengguna cukup menerima pesan umum.
5. **Indikator performa yang relevan.** _(Isi berdasarkan hasil Anda. Untuk halaman daftar barang, indikator yang paling relevan umumnya jumlah request dan transferred size, karena halaman memuat banyak gambar dan baris data. Untuk halaman login yang ringan, waktu muat awal.)_
6. **Temuan usability yang paling menghambat.** _(Isi dari hasil observasi: sebutkan titik kebingungan yang paling sering muncul pada R1 sampai R3 dan perbaikan yang diusulkan.)_
7. **Pengujian ulang setelah perbaikan.** Perbaikan dapat memperbaiki satu masalah tetapi merusak fungsi lain (regresi). Pengujian ulang memastikan masalah awal benar-benar teratasi dan fitur yang terkait tetap berfungsi.

---

## 14. Checklist Lampiran Laporan

| Komponen laporan | Sumber di dokumen ini |
|---|---|
| Halaman judul dan identitas | Bagian atas |
| Deskripsi aplikasi dan fitur yang diuji | Deskripsi Aplikasi |
| Lingkungan pengujian | Lingkungan Pengujian |
| Test case, hasil aktual, status, bukti | Bagian 2 dan 3 |
| Temuan debugging (gejala, penyebab, perbaikan, uji ulang) | Bagian 4 |
| Audit performa dua halaman dan perbandingan sebelum-sesudah | Bagian 5 dan 7 |
| Pagination dan pencarian AJAX (kode, pengujian AJ-01 sampai AJ-13) | Bagian 6 dan 8 |
| Evaluasi usability | Bagian 9 |
| Analisis dan rekomendasi | Bagian 10 |
| Kesimpulan dan lampiran screenshot | Bagian 11 dan folder `screenshots/` |

**Daftar screenshot yang diminta modul:** daftar data halaman pertama dan halaman berikutnya, hasil pencarian cocok, hasil pencarian tanpa data, tab Network yang memperlihatkan request Fetch dan respons JSON, serta bukti tiap test case dan audit performa.

Hindari menyertakan password, token sesi (termasuk `X-CSRF-Token` dan `Cookie` di tab Network), dan data pribadi responden pada laporan dan screenshot.
