# Praktikum 12 Integrasi API dan Web Dinamis

Dokumen ini disusun untuk memenuhi tugas **Praktikum 12 - Integrasi API dan Web Dinamis** pada mata kuliah Pemrograman Web. Praktikum ini **melanjutkan project Praktikum 10 dan 11** (repository `Lab10Web`, folder `lab10_php_oop`) dan tidak membuat aplikasi baru. Ke dalam aplikasi modular ditambahkan REST API berformat JSON dan halaman yang memakai Fetch API (AJAX) untuk membaca dan mengirim data tanpa memuat ulang halaman.

**Identitas Mahasiswa:**
- **Nama:** Gama Daya Laksana
- **NIM:** 312510051
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

---

## Deskripsi Project

Resource yang dilayani API adalah **barang** (tabel `data_barang`, sama dengan CRUD Praktikum 8 sampai 11). Modul memakai contoh `artikel`; pada project ini diganti `barang` agar sesuai dengan data yang sudah ada.

- **Endpoint** `api/barang.php` mendukung `GET`, `POST`, `PUT`, `PATCH`, dan `DELETE`, dengan respons JSON murni dan status HTTP yang sesuai.
- **Halaman demo** `barang/api-demo` mengambil data lewat Fetch, menampilkan status *loading*, *empty*, dan *error*, serta mengirim data baru lewat form tanpa reload.
- **Keamanan:** operasi tulis (`POST`, `PUT`, `PATCH`, `DELETE`) hanya untuk pengguna yang sudah login (session dari Praktikum 11) dan dilindungi token CSRF. Semua query memakai *prepared statement*.

Fitur CRUD biasa, class `Form`/`Database`/`Auth`, template, routing, dan autentikasi dari praktikum sebelumnya tetap berjalan.

## Tujuan

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data dari browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

## Kebutuhan Perangkat

- Project Praktikum 10 dan 11 yang sudah berjalan (routing, `Database`, login, dan session).
- XAMPP (Apache, MySQL/MariaDB, PHP 7.4 atau lebih baru).
- Browser dengan DevTools (Chrome atau Firefox) dan Visual Studio Code.
- Opsional: Postman atau Thunder Client.

## Instalasi dan Cara Menjalankan

1. Buka project di `C:\xampp\htdocs\Lab10Web\lab10_php_oop\`. Jangan membuat folder project baru.
2. Buat branch baru dari hasil Praktikum 11:
   ```bash
   git checkout praktikum-11
   git checkout -b praktikum-12
   ```
3. Buka **XAMPP Control Panel**, lalu *Start* **Apache** dan **MySQL**.
4. Tambahkan dan ubah file sesuai langkah praktikum di bawah.
5. Buka halaman demo: `http://localhost/Lab10Web/lab10_php_oop/barang/api-demo`.
6. Buka endpoint langsung: `http://localhost/Lab10Web/lab10_php_oop/api/barang.php`.

## Konfigurasi Database

Tidak ada perubahan skema. API memakai database `latihan_oop` dan tabel `data_barang` dari Praktikum 10. Tabel `users` (dengan `password_hash` dan `role`) dari Praktikum 11 dipakai untuk login, yang menentukan akses ke operasi tulis.

| Kolom `data_barang` | Tipe | Keterangan |
|---|---|---|
| `id_barang` | INT, AUTO_INCREMENT | Primary key |
| `kategori` | VARCHAR(30) | `Komputer`, `Elektronik`, atau `Hand Phone` |
| `nama` | VARCHAR(50) | Nama barang |
| `gambar` | VARCHAR(100) | Nama file gambar (tidak diubah lewat API JSON) |
| `harga_beli` | DECIMAL(10,0) | Harga beli |
| `harga_jual` | DECIMAL(10,0) | Harga jual |
| `stok` | INT | Jumlah stok |

## Struktur Direktori

Struktur Praktikum 10 dan 11 dipertahankan. Tanda `[BARU]` menunjukkan file baru dan `[UBAH]` menunjukkan file yang diperbarui.

```text
Lab10Web/
├── lab10_php_oop/
│   ├── .htaccess
│   ├── config.php
│   ├── index.php                    [UBAH] + route barang/api-demo
│   ├── api/                         [BARU]
│   │   └── barang.php               endpoint REST (JSON)
│   ├── class/
│   │   ├── Database.php             [UBAH] + getInsertId()
│   │   ├── Form.php
│   │   ├── Upload.php
│   │   └── Auth.php
│   ├── module/
│   │   ├── barang/
│   │   │   ├── index.php, tambah.php, ubah.php, hapus.php
│   │   │   └── api-demo.php         [BARU] halaman pemanggil API
│   │   ├── auth/                    (Praktikum 11)
│   │   ├── dashboard/
│   │   ├── profil/
│   │   └── admin/
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php              [UBAH] + menu Demo API
│   │   └── footer.php
│   └── assets/
│       ├── css/style.css
│       ├── img/
│       └── js/
│           └── barang-api.js        [BARU] kode Fetch
├── screenshots/
└── README.md
```

## Dokumentasi API

**Alamat dasar:** `http://localhost/Lab10Web/lab10_php_oop/api/barang.php`

Semua respons berformat JSON (`Content-Type: application/json; charset=utf-8`) dengan bentuk dasar `{"success": true/false, "message": "...", ...}`.

| Method | URL | Akses | Body | Sukses | Kemungkinan error |
|---|---|---|---|---|---|
| `GET` | `api/barang.php` | Publik | - | 200, daftar barang | 500 |
| `GET` | `api/barang.php?id=N` | Publik | - | 200, satu barang | 400, 404, 500 |
| `POST` | `api/barang.php` | Login + CSRF | JSON lengkap | 201, `id` baru | 400, 401, 403, 500 |
| `PUT` | `api/barang.php?id=N` | Login + CSRF | JSON lengkap | 200 | 400, 401, 403, 404, 500 |
| `PATCH` | `api/barang.php?id=N` | Login + CSRF | JSON sebagian | 200 | 400, 401, 403, 404, 500 |
| `DELETE` | `api/barang.php?id=N` | Login + CSRF | - | 200 | 400, 401, 403, 404, 500 |
| lainnya | - | - | - | - | 405 |

**Autentikasi:** operasi tulis memakai cookie session hasil login (Praktikum 11). Browser mengirim cookie otomatis pada request satu *origin*. Token CSRF dikirim lewat header `X-CSRF-Token` (token ditanam di halaman demo oleh server).

**Aturan validasi body (POST dan PUT):**

| Field | Aturan |
|---|---|
| `nama` | String, wajib, maksimal 50 karakter |
| `kategori` | Salah satu dari `Komputer`, `Elektronik`, `Hand Phone` |
| `harga_jual` | Angka, 0 sampai 9999999999 |
| `harga_beli` | Angka, 0 sampai 9999999999 |
| `stok` | Bilangan bulat, 0 atau lebih |

**Contoh respons `GET api/barang.php` (200):**

```json
{
  "success": true,
  "data": [
    {
      "id_barang": 1,
      "nama": "HP Samsung Android",
      "kategori": "Elektronik",
      "gambar": "hp_samsung.jpg",
      "harga_beli": 2000000.0,
      "harga_jual": 2400000.0,
      "stok": 5
    }
  ]
}
```

**Contoh request `POST api/barang.php`:**

```http
POST /Lab10Web/lab10_php_oop/api/barang.php
Content-Type: application/json
X-CSRF-Token: <token dari halaman>

{"nama":"Laptop Asus","kategori":"Komputer","harga_jual":8500000,"harga_beli":7500000,"stok":3}
```

**Respons sukses (201):**

```json
{ "success": true, "message": "Barang berhasil ditambahkan", "id": 4 }
```

**Respons validasi gagal (400):**

```json
{
  "success": false,
  "message": "Data tidak valid",
  "errors": ["Nama wajib diisi (maksimal 50 karakter)."]
}
```

**Respons tanpa login (401):**

```json
{ "success": false, "message": "Silakan login terlebih dahulu" }
```

---

## Langkah-langkah Praktikum

### 1. Konsep API, REST, dan JSON

| Istilah | Penjelasan | Contoh |
|---|---|---|
| API | Antarmuka komunikasi antarperangkat lunak | Frontend meminta daftar barang ke backend |
| REST API | Gaya perancangan API berbasis resource dan HTTP | `/api/barang.php` |
| Endpoint | Alamat resource yang menerima request | `GET api/barang.php` |
| Request | Pesan dari client ke server | Method, URL, header, body |
| Response | Balasan server ke client | Status HTTP, header, body |
| JSON | Format pertukaran data berbentuk teks | `{"id_barang":1,"nama":"HP Samsung"}` |
| Fetch/AJAX | Request HTTP asynchronous dari JavaScript | `fetch(API)` |

| Method | Tujuan | Contoh pada project ini |
|---|---|---|
| GET | Membaca data | Mengambil daftar barang |
| POST | Membuat data | Menambahkan barang |
| PUT | Mengganti seluruh resource | Memperbarui semua field barang |
| PATCH | Memperbarui sebagian | Mengubah stok saja |
| DELETE | Menghapus data | Menghapus barang |

Status HTTP yang dipakai: `200 OK`, `201 Created`, `400 Bad Request`, `401 Unauthorized`, `403 Forbidden`, `404 Not Found`, `405 Method Not Allowed`, dan `500 Internal Server Error`.

---

### 2. Memastikan Base Project Berjalan

Sebelum menambah API, pastikan project Praktikum 10 dan 11 berjalan: daftar barang tampil, tambah/ubah/hapus berfungsi, serta registrasi, login, dan logout bekerja. API bergantung pada session login dari Praktikum 11.

**Capture hasil**

![Struktur direktori setelah Praktikum 12](screenshots/02-struktur-direktori.png)

---

### 3. Memperluas Class `Database`

Properti koneksi `$conn` pada `Database` bersifat `protected`, sehingga endpoint tidak boleh mengaksesnya langsung (enkapsulasi dipertahankan). Endpoint memakai method publik yang sudah ada (`getAllBarang()`, `getBarang()`, `insertBarang()`, `updateBarang()`, `deleteBarang()`). Satu method baru ditambahkan untuk mengambil ID baris yang baru disimpan, yang dibutuhkan respons `201`.

Tambahkan sebelum kurung kurawal penutup class pada `class/Database.php`:

```php
/** ID dari INSERT terakhir pada koneksi ini. */
public function getInsertId()
{
    return $this->conn->insert_id;
}
```

---

### 4. Membuat Endpoint (`api/barang.php`)

Endpoint dibuat sebagai file PHP mandiri di folder `api/`. File ini mengirim JSON murni (tanpa template HTML) dan tidak melewati router `index.php`.

Struktur file:
1. **Fungsi bantu:** `kirimJson()`, `pesanError()`, `wajibLogin()`, `wajibCsrf()`, `ambilId()`, `bacaJson()`, `validasiBarang()`, dan `formatBarang()`.
2. **Pemeriksaan method:** method di luar `GET`, `POST`, `PUT`, `PATCH`, `DELETE` ditolak dengan **405**.
3. **Pemeriksaan akses:** semua method selain `GET` harus lolos `wajibLogin()` (**401**) lalu `wajibCsrf()` (**403**) sebelum menyentuh database.
4. **`switch`** untuk tiap method.
5. **`catch (Throwable)`** yang mencatat error ke log dan hanya mengirim pesan umum dengan status **500**.

Pada langkah ini bagian `GET` diuji lebih dulu. Bagian `POST` dijelaskan di langkah 6, dan `PUT`, `PATCH`, `DELETE` di langkah 8.

**`api/barang.php`**

```php
<?php
/**
 * REST API sederhana untuk resource "barang".
 * Method: GET, POST, PUT, PATCH, DELETE
 */
session_start();
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function kirimJson($status, $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function pesanError($status, $pesan, $detail = null)
{
    $hasil = ['success' => false, 'message' => $pesan];
    if ($detail) {
        $hasil['errors'] = $detail;
    }
    kirimJson($status, $hasil);
}

function wajibLogin()
{
    if (!isset($_SESSION['user'])) {
        pesanError(401, 'Silakan login terlebih dahulu');
    }
}

function wajibCsrf()
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        pesanError(403, 'Token CSRF tidak valid');
    }
}

function ambilId()
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        pesanError(400, 'ID tidak valid');
    }
    return $id;
}

function bacaJson()
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        pesanError(400, 'Body request harus berupa JSON yang valid');
    }
    return $input;
}

function validasiBarang($input)
{
    $kategoriValid = ['Komputer', 'Elektronik', 'Hand Phone'];
    $errors = [];

    $nama      = (isset($input['nama']) && is_string($input['nama'])) ? trim($input['nama']) : '';
    $kategori  = (isset($input['kategori']) && is_string($input['kategori'])) ? trim($input['kategori']) : '';
    $hargaJual = $input['harga_jual'] ?? null;
    $hargaBeli = $input['harga_beli'] ?? null;
    $stok      = $input['stok'] ?? null;

    if ($nama === '' || mb_strlen($nama) > 50) {
        $errors[] = 'Nama wajib diisi (maksimal 50 karakter).';
    }
    if (!in_array($kategori, $kategoriValid, true)) {
        $errors[] = 'Kategori tidak valid.';
    }
    if (!is_numeric($hargaJual) || $hargaJual < 0 || $hargaJual > 9999999999) {
        $errors[] = 'Harga jual harus berupa angka antara 0 dan 9999999999.';
    }
    if (!is_numeric($hargaBeli) || $hargaBeli < 0 || $hargaBeli > 9999999999) {
        $errors[] = 'Harga beli harus berupa angka antara 0 dan 9999999999.';
    }
    if (is_bool($stok) || filter_var($stok, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 2147483647]]) === false) {
        $errors[] = 'Stok harus berupa bilangan bulat (0 atau lebih).';
    }

    return [$errors, [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => (float)$hargaJual,
        'harga_beli' => (float)$hargaBeli,
        'stok'       => (int)$stok
    ]];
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

$method   = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    pesanError(405, 'Method tidak diizinkan');
}

// Operasi yang mengubah data wajib login dan membawa token CSRF
if ($method !== 'GET') {
    wajibLogin();
    wajibCsrf();
}

try {
    $db = new Database();

    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $barang = $db->getBarang(ambilId());
                if (!$barang) {
                    pesanError(404, 'Barang tidak ditemukan');
                }
                kirimJson(200, ['success' => true, 'data' => formatBarang($barang)]);
            }
            $data = array_map('formatBarang', $db->getAllBarang());
            kirimJson(200, ['success' => true, 'data' => $data]);
            break;

        case 'POST':
            [$errors, $data] = validasiBarang(bacaJson());
            if ($errors) {
                pesanError(400, 'Data tidak valid', $errors);
            }
            if ($db->insertBarang(
                $data['nama'], $data['kategori'],
                $data['harga_jual'], $data['harga_beli'], $data['stok'], null
            )) {
                kirimJson(201, [
                    'success' => true,
                    'message' => 'Barang berhasil ditambahkan',
                    'id'      => $db->getInsertId()
                ]);
            }
            pesanError(500, 'Gagal menyimpan barang');
            break;

        case 'PUT':
        case 'PATCH':
            $id   = ambilId();
            $lama = $db->getBarang($id);
            if (!$lama) {
                pesanError(404, 'Barang tidak ditemukan');
            }
            $input = bacaJson();
            if ($method === 'PATCH') {
                $input = array_merge($lama, $input);   // field yang tidak dikirim tetap memakai nilai lama
            }
            [$errors, $data] = validasiBarang($input);
            if ($errors) {
                pesanError(400, 'Data tidak valid', $errors);
            }
            if ($db->updateBarang(
                $id, $data['nama'], $data['kategori'],
                $data['harga_jual'], $data['harga_beli'], $data['stok'], null
            )) {
                kirimJson(200, ['success' => true, 'message' => 'Barang berhasil diperbarui']);
            }
            pesanError(500, 'Gagal memperbarui barang');
            break;

        case 'DELETE':
            $id = ambilId();
            if (!$db->getBarang($id)) {
                pesanError(404, 'Barang tidak ditemukan');
            }
            if ($db->deleteBarang($id)) {
                kirimJson(200, ['success' => true, 'message' => 'Barang berhasil dihapus']);
            }
            pesanError(500, 'Gagal menghapus barang');
            break;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    pesanError(500, 'Terjadi kesalahan pada server');
}
```

**Catatan rancangan:**
- Gambar (`gambar`) tidak diubah lewat API karena JSON tidak membawa file. Barang yang dibuat lewat API tidak punya gambar, dan `PUT`/`PATCH` mempertahankan gambar lama.
- Urutan pemeriksaan: method (405), login (401), CSRF (403), ID (400), data (404 atau 400), lalu database.
- Detail exception tidak pernah dikirim ke client, hanya ditulis ke `error_log`.

**Pengujian endpoint GET**

Buka `http://localhost/Lab10Web/lab10_php_oop/api/barang.php`. Respons harus berupa JSON murni tanpa header atau footer HTML. Coba juga `?id=1` (data satu barang), `?id=99999` (404), dan `?id=abc` (400).

**Capture hasil**

![JSON daftar barang](screenshots/04-json-get.png)
![JSON satu barang](screenshots/04-json-get-id.png)

---

### 5. Mengambil Data dengan Fetch

Halaman demo memanggil endpoint dengan Fetch, lalu menampilkan hasilnya sebagai tabel. Tiga keadaan ditangani: **loading** ("Memuat data..."), **empty** ("Belum ada barang."), dan **error** ("Gagal memuat data: ...").

Perbedaan dari contoh modul:
- Alamat API, alamat dasar, token CSRF, dan status login dikirim dari server lewat atribut `data-*`, sehingga tidak ada alamat `/Lab10Web` yang ditulis tetap di JavaScript.
- Data ditampilkan dengan `textContent` dan `createElement`, bukan `innerHTML`, sehingga karakter HTML di data tampil sebagai teks dan tidak dijalankan.
- Pengecekan `response.ok` dilakukan sebelum hasil diproses.

**Halaman demo: `module/barang/api-demo.php`**

```php
<h2>Data Barang dari API</h2>

<div id="app-barang"
     data-api="<?= e(BASE_URL) ?>api/barang.php"
     data-base="<?= e(BASE_URL) ?>"
     data-csrf="<?= e(Form::token()) ?>"
     data-login="<?= Auth::check() ? '1' : '0' ?>">

    <?php if (!Auth::check()): ?>
        <p><a href="<?= BASE_URL ?>auth/login">Login</a> untuk menambah, mengubah, atau menghapus data.</p>
    <?php endif; ?>

    <h3>Daftar Barang</h3>
    <div id="daftar-barang" aria-live="polite">Data akan dimuat...</div>

    <h3>Form Barang</h3>
    <form id="form-barang">
        <table class="form">
            <tr>
                <td><label for="f-nama">Nama Barang</label></td>
                <td><input type="text" id="f-nama" name="nama" maxlength="50" required></td>
            </tr>
            <tr>
                <td><label for="f-kategori">Kategori</label></td>
                <td>
                    <select id="f-kategori" name="kategori">
                        <?php foreach ($daftarKategori as $kat): ?>
                            <option value="<?= e($kat) ?>"><?= e($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="f-harga-jual">Harga Jual</label></td>
                <td><input type="number" id="f-harga-jual" name="harga_jual" min="0" required></td>
            </tr>
            <tr>
                <td><label for="f-harga-beli">Harga Beli</label></td>
                <td><input type="number" id="f-harga-beli" name="harga_beli" min="0" required></td>
            </tr>
            <tr>
                <td><label for="f-stok">Stok</label></td>
                <td><input type="number" id="f-stok" name="stok" min="0" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" id="tombol-simpan">Simpan Barang</button>
                    <button type="button" id="tombol-batal" hidden>Batal</button>
                </td>
            </tr>
        </table>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</div>

<script src="<?= BASE_URL ?>assets/js/barang-api.js" defer></script>
```

**Pendaftaran route di `index.php`** (tambahkan pada array `$routes`, route ini publik agar penolakan 401 dapat diuji):

```php
"barang/api-demo" => __DIR__ . "/module/barang/api-demo.php",
```

**Menu di `template/sidebar.php`** (tambahkan satu baris ini pada cabang login maupun tamu, setelah "Daftar Barang"):

```php
<a class="<?= $routeKey === 'barang/api-demo' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/api-demo">Demo API</a>
```

**JavaScript: `assets/js/barang-api.js`**

Seluruh kode dibungkus dalam fungsi yang langsung dijalankan (IIFE), sehingga `loadBarang()` tersedia untuk bagian form yang sama tanpa mencemari *scope* global.

```js
(function () {
    'use strict';

    const app = document.getElementById('app-barang');
    if (!app) return;

    const API   = app.dataset.api;
    const BASE  = app.dataset.base;
    const CSRF  = app.dataset.csrf;
    const LOGIN = app.dataset.login === '1';

    const daftar       = document.getElementById('daftar-barang');
    const form         = document.getElementById('form-barang');
    const pesan        = document.getElementById('pesan-api');
    const tombolSimpan = document.getElementById('tombol-simpan');
    const tombolBatal  = document.getElementById('tombol-batal');

    let idDiubah = null;   // null = mode tambah (POST), angka = mode ubah (PUT)

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    // Pembungkus fetch: memeriksa response.ok dan mengambil pesan error dari JSON
    async function kirim(method, url, body) {
        const opsi = { method: method, headers: { 'Accept': 'application/json' } };
        if (body !== undefined) {
            opsi.headers['Content-Type'] = 'application/json';
            opsi.body = JSON.stringify(body);
        }
        if (method !== 'GET') {
            opsi.headers['X-CSRF-Token'] = CSRF;
        }

        const response = await fetch(url, opsi);

        let hasil = {};
        try {
            hasil = await response.json();
        } catch (e) {
            // Respons bukan JSON; hasil dibiarkan kosong
        }

        if (!response.ok) {
            let teks = hasil.message || ('HTTP ' + response.status);
            if (Array.isArray(hasil.errors)) {
                teks += ': ' + hasil.errors.join(' ');
            }
            throw new Error(teks);
        }
        return hasil;
    }

    function tombol(label, aksi) {
        const el = document.createElement('button');
        el.type = 'button';
        el.textContent = label;
        el.addEventListener('click', aksi);
        return el;
    }

    function buatTabel(data) {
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
        data.forEach(function (barang) {
            const baris = badan.insertRow();

            const sel = baris.insertCell();
            if (barang.gambar) {
                const img = document.createElement('img');
                const berkas = String(barang.gambar).split('/').pop();
                img.src = BASE + 'assets/img/' + encodeURIComponent(berkas);
                img.alt = barang.nama;
                sel.appendChild(img);
            }

            baris.insertCell().textContent = barang.nama;
            baris.insertCell().textContent = barang.kategori;
            baris.insertCell().textContent = formatRupiah(barang.harga_beli);
            baris.insertCell().textContent = formatRupiah(barang.harga_jual);
            baris.insertCell().textContent = barang.stok;

            if (LOGIN) {
                baris.insertCell().append(
                    tombol('Ubah', function () { mulaiUbah(barang); }),
                    ' ',
                    tombol('Hapus', function () { hapusBarang(barang); })
                );
            }
        });

        return tabel;
    }

    async function loadBarang() {
        daftar.textContent = 'Memuat data...';
        try {
            const hasil = await kirim('GET', API);
            if (!hasil.success) {
                throw new Error(hasil.message || 'Gagal mengambil data');
            }
            if (hasil.data.length === 0) {
                daftar.textContent = 'Belum ada barang.';
                return;
            }
            daftar.replaceChildren(buatTabel(hasil.data));
        } catch (error) {
            daftar.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    function mulaiUbah(barang) {
        idDiubah = barang.id_barang;
        form.elements['nama'].value       = barang.nama;
        form.elements['kategori'].value   = barang.kategori;
        form.elements['harga_jual'].value = barang.harga_jual;
        form.elements['harga_beli'].value = barang.harga_beli;
        form.elements['stok'].value       = barang.stok;
        tombolSimpan.textContent = 'Perbarui Barang';
        tombolBatal.hidden = false;
        pesan.textContent = 'Mengubah barang: ' + barang.nama;
        form.scrollIntoView({ behavior: 'smooth' });
    }

    function batalUbah() {
        idDiubah = null;
        form.reset();
        tombolSimpan.textContent = 'Simpan Barang';
        tombolBatal.hidden = true;
    }

    async function hapusBarang(barang) {
        if (!confirm('Hapus barang "' + barang.nama + '"?')) return;

        pesan.textContent = 'Menghapus data...';
        try {
            const hasil = await kirim('DELETE', API + '?id=' + encodeURIComponent(barang.id_barang));
            pesan.textContent = hasil.message;
            if (idDiubah === barang.id_barang) batalUbah();
            await loadBarang();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const payload = {
            nama:       form.elements['nama'].value.trim(),
            kategori:   form.elements['kategori'].value,
            harga_jual: form.elements['harga_jual'].value.trim(),
            harga_beli: form.elements['harga_beli'].value.trim(),
            stok:       form.elements['stok'].value.trim()
        };

        const method = idDiubah === null ? 'POST' : 'PUT';
        const url    = idDiubah === null ? API : API + '?id=' + encodeURIComponent(idDiubah);

        pesan.textContent = 'Mengirim data...';
        try {
            const hasil = await kirim(method, url, payload);
            pesan.textContent = hasil.message;
            batalUbah();
            await loadBarang();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });

    tombolBatal.addEventListener('click', function () {
        batalUbah();
        pesan.textContent = '';
    });

    document.addEventListener('DOMContentLoaded', loadBarang);
})();
```

Karena skrip dimuat dengan atribut `defer`, `DOMContentLoaded` tetap dijalankan setelah skrip dieksekusi, sehingga `loadBarang()` terpanggil otomatis.

**Pengujian:** buka `barang/api-demo`. Tabel barang tampil tanpa reload. Buka **DevTools, tab Network**, muat ulang halaman, lalu klik request `barang.php` untuk melihat URL, method, status, dan respons.

**Capture hasil**

![Halaman demo menampilkan data dari API](screenshots/05-demo-get.png)
![Network tab: request GET](screenshots/05-network-get.png)

---

### 6. Mengirim Data dengan POST

Bagian `POST` pada endpoint menerima body JSON dari browser dengan urutan pemeriksaan berikut.

1. **Login:** jika `$_SESSION['user']` tidak ada, API membalas **401** dalam bentuk JSON. API tidak mengalihkan ke halaman HTML, karena Fetch membutuhkan respons yang dapat dibaca program.
2. **CSRF:** header `X-CSRF-Token` dibandingkan dengan token di session memakai `hash_equals()`. Jika salah, balasannya **403**.
3. **Validasi server:** `validasiBarang()` memeriksa nama, kategori (daftar putih), harga, dan stok. Jika ada yang tidak valid, balasannya **400** beserta daftar `errors`.
4. **Simpan:** `insertBarang()` memakai *prepared statement*. Jika berhasil, balasannya **201** beserta `id` baru dari `getInsertId()`.

Validasi di JavaScript (`required`, `min`) hanya membantu pengguna. Validasi yang menentukan tetap di server, karena request dapat dikirim tanpa melalui form (misalnya lewat Console atau Postman).

**Pengujian:** login terlebih dahulu, buka `barang/api-demo`, isi form, lalu klik **Simpan Barang**. Pesan sukses muncul dan tabel diperbarui tanpa reload. Periksa juga tabel `data_barang` di phpMyAdmin.

**Capture hasil**

![Barang baru muncul tanpa reload](screenshots/06-post-berhasil.png)
![Network tab: request POST (payload dan status 201)](screenshots/06-network-post.png)
![Data tersimpan di phpMyAdmin](screenshots/06-db-tersimpan.png)

---

### 7. Mengirim Form menggunakan Fetch

Form pada halaman demo tidak dikirim dengan cara biasa. Pada *event* `submit`, `event.preventDefault()` menahan pengiriman bawaan browser. Kode lalu mengubah isian menjadi objek JavaScript, mengirimnya dengan `fetch()` memakai `JSON.stringify()`, membaca hasil dengan `response.json()`, menampilkan pesan, mengosongkan form, dan memanggil `loadBarang()` untuk memperbarui tabel.

Seluruh kodenya sudah ada pada `barang-api.js` di langkah 5 (bagian `form.addEventListener('submit', ...)`). Fungsi `loadBarang()` dan penanganan submit berada dalam *scope* yang sama (IIFE), sesuai petunjuk modul agar fungsi tersedia dengan terencana.

**Pengujian penolakan input tidak valid:**
- Kosongkan nama lalu kirim lewat Console (form HTML biasanya mencegah ini lebih dulu), atau kirim kategori di luar daftar.
- Kirim dari Console untuk melewati validasi browser:

```js
const app = document.getElementById('app-barang');
fetch(app.dataset.api, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': app.dataset.csrf },
    body: JSON.stringify({ nama: '', kategori: 'Mobil', harga_jual: -5, harga_beli: 'abc', stok: 1.5 })
}).then(r => r.json().then(j => console.log(r.status, j)));
```

Hasil yang diharapkan: status **400** dan daftar pesan kesalahan.

**Capture hasil**

![Penolakan input tidak valid (400)](screenshots/07-post-tidak-valid.png)

---

### 8. Pengayaan: PUT, PATCH, dan DELETE

Tiga method tambahan sudah ada pada `switch` endpoint.

| Method | Perilaku |
|---|---|
| `PUT ?id=N` | Mengganti seluruh data barang. Semua field wajib dikirim dan valid |
| `PATCH ?id=N` | Mengubah sebagian. Field yang tidak dikirim memakai nilai lama (`array_merge`), lalu seluruh data divalidasi ulang |
| `DELETE ?id=N` | Menghapus barang. ID harus berupa bilangan bulat positif, dan barang harus ada (jika tidak, 404) |

Ketiganya memakai ID dari *query string* yang divalidasi dengan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`, memakai *prepared statement* (melalui method `Database`), serta wajib login dan token CSRF.

Di halaman demo, tombol **Ubah** memuat data ke form lalu mengirimnya dengan `PUT`, dan tombol **Hapus** mengirim `DELETE` setelah konfirmasi. Tombol aksi hanya tampil untuk pengguna yang sudah login.

**Pengujian `PATCH` lewat Console** (hanya mengubah stok barang dengan id 1):

```js
const app = document.getElementById('app-barang');
fetch(app.dataset.api + '?id=1', {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': app.dataset.csrf },
    body: JSON.stringify({ stok: 10 })
}).then(r => r.json().then(j => console.log(r.status, j)));
```

**Capture hasil**

![Ubah barang lewat PUT](screenshots/08-put.png)
![Hapus barang lewat DELETE](screenshots/08-delete.png)

---

### 9. Pengujian API

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | `GET` endpoint barang | 200 dan JSON daftar barang |
| 2 | `GET` saat tabel kosong | 200, `data` berupa array kosong, halaman menampilkan "Belum ada barang." |
| 3 | `POST` dengan data tidak valid | 400 dan pesan validasi |
| 4 | `POST` tanpa login | 401 dan JSON (bukan redirect HTML) |
| 5 | `POST` valid setelah login | 201 dan data tersimpan |
| 6 | Method tidak didukung (misalnya `OPTIONS`) | 405 |
| 7 | Database tidak tersedia | 500 dengan pesan umum |
| 8 | Fetch gagal jaringan | Pesan error terlihat di halaman |
| 9 | Data berisi karakter HTML | Tampil sebagai teks, bukan dieksekusi |
| 10 | `GET ?id=99999` | 404 |
| 11 | `GET ?id=abc` | 400 |
| 12 | `POST` tanpa header CSRF (setelah login) | 403 |
| 13 | `PUT` atau `DELETE` tanpa login | 401 |
| 14 | `DELETE` barang yang tidak ada | 404 |
| 15 | CRUD biasa dan login Praktikum 10-11 | Tetap berjalan |

**Cara menguji skenario khusus:**
- **Skenario 2:** salin tabel lebih dulu dengan `CREATE TABLE data_barang_backup AS SELECT * FROM data_barang;`, kosongkan tabel dengan `DELETE FROM data_barang;`, uji, lalu kembalikan dengan `INSERT INTO data_barang SELECT * FROM data_barang_backup;` dan `DROP TABLE data_barang_backup;`.
- **Skenario 4:** logout, buka `barang/api-demo`, isi form, lalu kirim. Pesan "Gagal: Silakan login terlebih dahulu" muncul.
- **Skenario 6:** di Console halaman demo, jalankan `fetch(document.getElementById('app-barang').dataset.api, {method: 'OPTIONS'}).then(r => console.log(r.status))`. Hasilnya `405`.
- **Skenario 7:** *Stop* MySQL di XAMPP, lalu buka endpoint. Respons berisi pesan umum, bukan detail database. Hidupkan MySQL kembali.
- **Skenario 8:** buka halaman demo lebih dulu, lalu pada DevTools, tab Network, pilih **Offline**. Kirim form **tanpa memuat ulang halaman** (memuat ulang akan gagal karena halaman demo itu sendiri tidak bisa dimuat). Pesan "Gagal: Failed to fetch" muncul di bawah form. Kembalikan pilihan ke **No throttling** setelah selesai.
- **Skenario 9:** tambahkan barang bernama `<b>uji</b>` atau `<img src=x onerror=alert(1)>`. Teks tampil apa adanya dan tidak ada *alert*.

**Alat pengujian:**
- **DevTools, Network:** periksa URL, method, status, *request payload*, dan *response*.
- **DevTools, Console:** periksa error JavaScript.
- **phpMyAdmin:** periksa perubahan data.
- **Opsional:** Postman atau Thunder Client.

**Capture hasil**

![POST tanpa login (401)](screenshots/09-post-tanpa-login.png)
![Method tidak didukung (405)](screenshots/09-method-405.png)
![Karakter HTML tampil sebagai teks](screenshots/09-karakter-html.png)
![Pesan error saat fetch gagal](screenshots/09-error-state.png)

---

### 10. Keamanan Dasar API

| Prinsip | Penerapan pada project ini |
|---|---|
| Validasi di server | `validasiBarang()` memeriksa semua field dan batas nilainya |
| Prepared statement | Semua query lewat method `Database` yang memakai `prepare()` dan `bind_param()` |
| Status HTTP tepat | 200, 201, 400, 401, 403, 404, 405, 500 sesuai situasi |
| Tidak membocorkan detail error | Exception hanya ditulis ke `error_log`, client menerima pesan umum |
| `Content-Type` JSON | `application/json; charset=utf-8` pada setiap respons |
| Autentikasi operasi tulis | `wajibLogin()` memeriksa session hasil login Praktikum 11 |
| Perlindungan CSRF | Header `X-CSRF-Token` dibandingkan dengan token session |
| Tidak ada rahasia di JavaScript | Hanya token CSRF sesi yang ditanam, tanpa password atau kunci privat |
| Tidak mengirim data sensitif | Respons barang tidak memuat data pengguna, apalagi `password_hash` |
| Mencegah XSS di frontend | Data ditampilkan dengan `textContent`, bukan `innerHTML` |
| HTTPS | Dipakai pada server publik (pada lokal XAMPP memakai HTTP) |

---

## Kendala dan Cara Mengatasinya

| Kendala | Penyebab | Solusi |
|---|---|---|
| `Unexpected token '<'` pada Console | Respons bukan JSON (ada error atau warning PHP, atau URL salah) | Buka endpoint langsung di browser, periksa path, dan lihat `error.log` |
| 404 pada `api/barang.php` | File tidak berada di `lab10_php_oop/api/` atau salah nama | Periksa letak dan nama file |
| 401 padahal sudah login | Halaman dibuka lewat alamat berbeda (`127.0.0.1` dan `localhost` tidak berbagi cookie) | Gunakan satu alamat yang sama, misalnya `localhost`, untuk login dan demo |
| 403 "Token CSRF tidak valid" | Halaman demo lama dibuka ulang atau session berganti | Muat ulang halaman demo agar token baru ditanam |
| Tombol Ubah/Hapus tidak muncul | Belum login, atau halaman belum dimuat ulang setelah login | Login lalu muat ulang halaman demo |
| Gambar tidak tampil di tabel API | `data-base` salah atau file tidak ada di `assets/img/` | Periksa `BASE_URL` dan nama file |
| JavaScript tidak berubah setelah diedit | Browser menyimpan versi lama | Tekan **Ctrl + F5** |
| `loadBarang is not defined` | Fungsi dan penanganan submit berada di file atau *scope* berbeda | Gunakan satu file dan satu IIFE seperti pada `barang-api.js` |
| *Headers already sent* pada endpoint | Ada spasi atau output sebelum `<?php` | Pastikan `<?php` berada di baris pertama tanpa spasi atau BOM |
| 500 saat POST harga besar | Nilai melebihi `DECIMAL(10,0)` | Batasi harga maksimal 9999999999 (sudah divalidasi di server) |

---

## Pertanyaan Pemahaman

1. **API** adalah antarmuka yang memungkinkan dua perangkat lunak berkomunikasi. **REST API** adalah API yang dirancang dengan gaya REST, yaitu berbasis resource yang diakses lewat URL dan HTTP method standar (GET, POST, PUT, DELETE).
2. **Endpoint** adalah alamat (URL) sebuah resource yang menerima request, misalnya `api/barang.php`. Endpoint menentukan apa yang diminta client dan bagaimana server menjawab.
3. `GET` membaca data, `POST` membuat data baru, `PUT` mengganti seluruh resource, `PATCH` mengubah sebagian resource, dan `DELETE` menghapus resource.
4. JSON ringan, mudah dibaca manusia, tidak bergantung pada bahasa pemrograman, dan dapat langsung diproses JavaScript lewat `JSON.parse()` atau `response.json()`, serta PHP lewat `json_encode()` dan `json_decode()`.
5. Body JSON mengirim data terstruktur (objek dan array) sebagai teks JSON dengan `Content-Type: application/json`, dan dibaca dari `php://input`. Body *form-urlencoded* mengirim pasangan `kunci=nilai` yang dibaca PHP otomatis lewat `$_POST`.
6. `response.ok` bernilai `false` untuk status 4xx dan 5xx. Fetch tidak melempar error untuk status itu (hanya untuk kegagalan jaringan), sehingga tanpa pemeriksaan, pesan error server bisa diproses seolah-olah data yang benar.
7. `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim sebagai body request. `response.json()` membaca body respons dan mengubah teks JSON menjadi objek JavaScript.
8. Request dapat dikirim tanpa melewati form dan validasi JavaScript (misalnya lewat Console atau Postman), sehingga validasi di browser mudah dilewati. Hanya validasi di server yang menjamin data aman dan benar.
9. Cookie session dikirim browser otomatis pada setiap request ke situs yang sama, termasuk request yang dipicu halaman lain milik penyerang. Tanpa token CSRF, penyerang bisa membuat browser korban yang sedang login mengirim operasi tulis tanpa sepengetahuannya.
10. **401** berarti belum terautentikasi (belum login). **403** berarti sudah dikenali tetapi tidak berhak (atau token CSRF salah). **404** berarti resource tidak ditemukan. **500** berarti terjadi kesalahan di server.
