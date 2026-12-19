# Praktikum 11 Autentikasi dan Manajemen Sesi PHP

Dokumen ini disusun untuk memenuhi tugas **Praktikum 11 - Autentikasi dan Manajemen Sesi PHP** pada mata kuliah Pemrograman Web. Praktikum ini **melanjutkan project Praktikum 10** (repository `Lab10Web`, folder `lab10_php_oop`) dan tidak membuat aplikasi baru. Fitur registrasi, login, logout, session, dan hak akses (role) ditambahkan ke kerangka aplikasi OOP modular yang sudah ada.

**Identitas Mahasiswa:**
- **Nama:** Gama Daya Laksana
- **NIM:** 312510051
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

---

## Deskripsi Project

Aplikasi Data Barang dari Praktikum 10 kini memiliki sistem autentikasi:

- **Registrasi** pengguna dengan validasi dan password yang di-*hash*.
- **Login** dengan `password_verify()` dan session yang diperbarui ID-nya.
- **Logout** yang menghapus data session dan cookie session.
- **Pembatasan akses route** di sisi server: halaman tambah, ubah, dan hapus barang hanya dapat dibuka setelah login.
- **Hak akses berdasarkan role**: route `admin/kelola` hanya untuk role `admin`.
- **Dashboard** dan **profil** pengguna yang menampilkan data dari session.

Seluruh fitur Praktikum 10 (class `Form`, `Database`, `Upload`, template, routing whitelist, dan CRUD barang) tetap dipertahankan.

## Tujuan

1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP dan membatasi akses route berdasarkan status login dan role.
5. Mengintegrasikan fitur autentikasi dengan `Database`, router, module, dan template Praktikum 10.

## Kebutuhan Perangkat

- Project Praktikum 10 yang sudah berjalan (routing URL rewrite dan koneksi database).
- XAMPP (Apache dengan `mod_rewrite`, MySQL/MariaDB, PHP 7.4 atau lebih baru).
- Browser web dan Visual Studio Code.

## Instalasi dan Cara Menjalankan

1. Buka project Praktikum 10 di `C:\xampp\htdocs\Lab10Web\lab10_php_oop\`. Jangan membuat folder project baru.
2. Buat branch baru agar hasil Praktikum 10 tidak berubah:
   ```bash
   git checkout -b praktikum-11
   ```
3. Buka **XAMPP Control Panel**, lalu *Start* **Apache** dan **MySQL**.
4. Ubah tabel `users` (lihat bagian **Konfigurasi Database**).
5. Tambahkan dan ubah file sesuai langkah praktikum di bawah.
6. Buka `http://localhost/Lab10Web/lab10_php_oop/` di browser.

`RewriteBase` pada `.htaccess` tidak berubah (`/Lab10Web/lab10_php_oop/`). Seluruh tautan memakai `BASE_URL` dari Praktikum 10, sehingga tidak ada alamat yang ditulis tetap.

## Konfigurasi Database

Database tetap `latihan_oop`. Tabel `users` dari Praktikum 10 (kolom `id`, `nama`, `email`) ditambah kolom `password_hash` dan `role`.

**Jika tabel `users` masih kosong atau hanya berisi data uji Latihan 3** (cara yang dipakai):

```sql
USE latihan_oop;

TRUNCATE TABLE users;

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

**Jika tabel sudah berisi akun yang harus dipertahankan**, lakukan migrasi bertahap. Jangan mengisi kolom hash dengan password teks biasa:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Isi password_hash akun lama dengan hash (dibuat lewat password_hash() di PHP),
-- lalu ubah kolom menjadi wajib diisi:
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
```

**Struktur akhir tabel `users`:**

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120) | Unik (UNIQUE) |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20) | Bawaan `user`; nilai lain: `admin` |

Indeks `UNIQUE` pada `email` sudah dibuat sejak Praktikum 10.

> **Catatan:** setelah perubahan ini, `insertUser()` dan `user.php` dari Latihan 3 Praktikum 10 tidak dipakai lagi. Kolom `password_hash` wajib diisi, sehingga pembuatan akun sekarang dilakukan lewat halaman registrasi.

## Struktur Direktori

Struktur Praktikum 10 dipertahankan. Tanda `[BARU]` menunjukkan file baru dan `[UBAH]` menunjukkan file Praktikum 10 yang diperbarui.

```text
Lab10Web/
├── lab10_php_oop/
│   ├── .htaccess
│   ├── config.php
│   ├── index.php                 [UBAH] session, Auth, route auth, proteksi route
│   ├── class/
│   │   ├── Database.php          [UBAH] + findUserByEmail(), registerUser()
│   │   ├── Form.php
│   │   ├── Upload.php
│   │   └── Auth.php              [BARU] pemeriksaan login dan role
│   ├── module/
│   │   ├── barang/               (CRUD dari Praktikum 10)
│   │   │   ├── index.php         [UBAH] tombol aksi hanya untuk pengguna login
│   │   │   ├── tambah.php
│   │   │   ├── ubah.php
│   │   │   └── hapus.php
│   │   ├── auth/                 [BARU]
│   │   │   ├── register.php
│   │   │   ├── login.php
│   │   │   └── logout.php
│   │   ├── dashboard/            [BARU]
│   │   │   └── index.php
│   │   ├── profil/               [BARU]
│   │   │   └── index.php
│   │   └── admin/                [BARU]
│   │       └── kelola.php
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php           [UBAH] menu sesuai status login
│   │   └── footer.php
│   └── assets/
│       ├── css/style.css         [UBAH] tambahan gaya form login dan sidebar
│       └── img/
├── screenshots/
└── README.md
```

## Daftar Route

| Route | File | Hak akses |
|---|---|---|
| `barang/index` (default) | `module/barang/index.php` | Publik |
| `barang/tambah` | `module/barang/tambah.php` | Harus login |
| `barang/ubah?id=...` | `module/barang/ubah.php` | Harus login |
| `barang/hapus` | `module/barang/hapus.php` | Harus login (POST) |
| `auth/register` | `module/auth/register.php` | Tamu (yang sudah login dialihkan) |
| `auth/login` | `module/auth/login.php` | Tamu (yang sudah login dialihkan) |
| `auth/logout` | `module/auth/logout.php` | POST dengan token CSRF |
| `dashboard/index` | `module/dashboard/index.php` | Harus login |
| `profil/index` | `module/profil/index.php` | Harus login |
| `admin/kelola` | `module/admin/kelola.php` | Role `admin` |
| route lain | pesan 404 | Status HTTP 404 |

## Akun Uji

Password tidak dicantumkan di repository. Akun dibuat lewat halaman registrasi dengan password yang ditentukan sendiri (minimal 8 karakter).

| Email | Role | Cara membuat |
|---|---|---|
| `user@example.com` | `user` | Registrasi biasa |
| `admin@example.com` | `admin` | Registrasi biasa, lalu ubah role lewat phpMyAdmin (lihat langkah 13.3) |

---

## Langkah-langkah Praktikum

### 1. Memastikan Base Project Berjalan

Sebelum menambah fitur, pastikan project Praktikum 10 berjalan: daftar barang tampil, tambah, ubah, dan hapus berfungsi, serta URL ringkas (`.../barang/index`) terbaca. Setelah itu buat branch `praktikum-11`.

**Capture hasil**

![Struktur direktori setelah Praktikum 11](screenshots/01-struktur-direktori.png)

---

### 2. Konsep Autentikasi dan Session

| Istilah | Penjelasan | Contoh |
|---|---|---|
| Autentikasi | Memastikan identitas pengguna | Memeriksa email dan password |
| Otorisasi | Menentukan hak akses pengguna | Hanya pengguna login yang membuka dashboard |
| Session | Data sementara di server yang diacu session ID | Menyimpan id, nama, email, role |
| Cookie | Data kecil yang disimpan browser | Browser menyimpan cookie session ID |
| Password hash | Representasi satu arah dari password | `password_hash()` dan `password_verify()` |

**Alur:** browser mengirim kredensial, server mencari akun berdasarkan email, `password_verify()` memeriksa password, session dibuat, lalu route terproteksi dapat diakses. Logout menghapus data session dan menghentikan session.

**Prinsip keamanan yang diterapkan:**
- Password tidak disimpan sebagai teks biasa, hanya hasil `password_hash()`.
- Password diperiksa dengan `password_verify()`.
- Query yang menerima input memakai *prepared statement*.
- `session_start()` dipanggil sebelum output (di awal `index.php`).
- `session_regenerate_id(true)` dipanggil setelah login.
- Pemeriksaan login dan role dilakukan di sisi server pada setiap route terlindungi.
- Data pengguna di-*escape* dengan `htmlspecialchars()` (fungsi `e()`).
- Form login, registrasi, dan logout memakai token CSRF.

---

### 3. Mempersiapkan Database

Jalankan SQL dari bagian **Konfigurasi Database** melalui tab **SQL** di phpMyAdmin, lalu buka struktur tabel `users` untuk memastikan kolom `password_hash` dan `role` sudah ada.

**Capture hasil**

![Struktur tabel users](screenshots/03-struktur-tabel-users.png)

---

### 4. Memperluas Class `Database`

Buka `class/Database.php`. Constructor, koneksi, konfigurasi, dan method CRUD yang sudah ada **tidak diganti**. Tambahkan dua method berikut sebelum kurung kurawal penutup class, dan perbarui `getAllUsers()` agar ikut membaca kolom `role`.

```php
public function findUserByEmail($email)
{
    return $this->fetchOne(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1",
        "s", [$email]
    );
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";   // role selalu 'user', tidak bisa dipilih dari form
    return $this->execute(
        "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
        "ssss", [$nama, $email, $passwordHash, $role]
    ) !== false;
}
```

Perubahan pada `getAllUsers()`:

```php
public function getAllUsers()
{
    return $this->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id");
}
```

Method ini memakai helper `fetchOne()` dan `execute()` dari Praktikum 10, yang sudah berbasis *prepared statement*. Role pada `registerUser()` ditetapkan di server, sehingga pengguna tidak dapat mendaftar sebagai admin.

---

### 5. Membuat Class `Auth`

Class ini memusatkan pemeriksaan status login dan role. Session sudah dimulai oleh `index.php`, dan alamat tujuan memakai `BASE_URL`.

**`class/Auth.php`**

```php
<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Silakan login terlebih dahulu."];
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
```

---

### 6. Memperbarui Front Controller (`index.php`)

Perubahan dari Praktikum 10:
- `session_set_cookie_params()` agar cookie session tidak dapat dibaca JavaScript (`httponly`) dan lebih aman (`samesite`).
- Memuat `Auth.php`.
- Mendaftarkan route autentikasi, dashboard, profil, dan admin ke whitelist.
- Daftar `$protectedRoutes` (harus login) dan `$adminRoutes` (harus role admin), diperiksa **sebelum** template dimuat.
- Fungsi bantu `ambilPost()` untuk membaca input POST berupa string.

```php
<?php
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Upload.php";
require_once __DIR__ . "/class/Auth.php";

// Alamat dasar aplikasi, dipakai untuk semua tautan dan aset
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/");

function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

function formatRupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

/** Mengambil input POST bertipe string (password tidak di-trim). */
function ambilPost($kunci, $trim = true)
{
    $nilai = $_POST[$kunci] ?? "";
    if (!is_string($nilai)) return "";
    return $trim ? trim($nilai) : $nilai;
}

$daftarKategori = [
    "Komputer"   => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
];

$path     = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "barang";
$page     = $segments[1] ?? "index";

$routes = [
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Route yang hanya boleh dibuka setelah login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus"
];

// Route yang hanya boleh dibuka oleh role admin
$adminRoutes = [
    "admin/kelola"
];

$routeKey = $module . "/" . $page;

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";

try {
    if (isset($routes[$routeKey])) {
        require $routes[$routeKey];
    } else {
        http_response_code(404);
        echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
        echo '<p><a href="' . BASE_URL . 'barang/index">Kembali ke daftar barang</a></p>';
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "<h2>Terjadi kesalahan pada aplikasi</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
```

Router tetap memakai **whitelist**: path file tidak pernah dibentuk dari input URL.

---

### 7. Membuat Modul Registrasi

`module/auth/register.php` menerima nama, email, password, dan konfirmasi password. Validasi dilakukan di server: nama dan email valid, password minimal 8 karakter, konfirmasi cocok, dan email belum terdaftar. Password di-*hash* dengan `password_hash()` sebelum disimpan. Pengguna yang sudah login dialihkan ke dashboard, dan isian nama serta email tidak hilang bila ada kesalahan.

```php
<?php
if (Auth::check()) {
    header("Location: " . BASE_URL . "dashboard/index");
    exit;
}

$pesan = "";
$nama  = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    $nama       = ambilPost("nama");
    $email      = ambilPost("email");
    $password   = ambilPost("password", false);
    $konfirmasi = ambilPost("konfirmasi", false);

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        $db = new Database();
        if ($db->findUserByEmail($email)) {
            $pesan = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if ($db->registerUser($nama, $email, $hash)) {
                $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Registrasi berhasil. Silakan login."];
                header("Location: " . BASE_URL . "auth/login");
                exit;
            }
            $pesan = "Registrasi gagal.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <p class="error"><?= e($pesan) ?></p>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>auth/register">
    <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
    <table class="form">
        <tr>
            <td><label>Nama</label></td>
            <td><input type="text" name="nama" value="<?= e($nama) ?>" required></td>
        </tr>
        <tr>
            <td><label>Email</label></td>
            <td><input type="email" name="email" value="<?= e($email) ?>" required></td>
        </tr>
        <tr>
            <td><label>Password</label></td>
            <td><input type="password" name="password" minlength="8" required></td>
        </tr>
        <tr>
            <td><label>Konfirmasi Password</label></td>
            <td><input type="password" name="konfirmasi" minlength="8" required></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Daftar</button></td>
        </tr>
    </table>
</form>
<p><a href="<?= BASE_URL ?>auth/login">Sudah punya akun? Login</a></p>
```

HTML native dipakai agar atribut `required`, `minlength`, dan tipe `email` terlihat jelas. Validasi di server tetap wajib, karena validasi browser mudah dilewati.

**Capture hasil**

![Form registrasi](screenshots/07-register.png)
![Registrasi ditolak (validasi)](screenshots/07-register-gagal.png)
![Registrasi berhasil](screenshots/07-register-berhasil.png)
![Hash password di phpMyAdmin](screenshots/07-hash-password.png)

---

### 8. Membuat Modul Login

`module/auth/login.php` mengambil pengguna berdasarkan email, lalu memeriksa password dengan `password_verify()`. Jika benar, ID session diperbarui dengan `session_regenerate_id(true)` untuk mencegah *session fixation*, dan data pengguna disimpan ke `$_SESSION["user"]`. Password dan hash **tidak** disimpan di session.

Pesan gagal dibuat umum agar aplikasi tidak membocorkan apakah suatu email terdaftar.

```php
<?php
if (Auth::check()) {
    header("Location: " . BASE_URL . "dashboard/index");
    exit;
}

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    $email    = ambilPost("email");
    $password = ambilPost("password", false);

    $db   = new Database();
    $user = $db->findUserByEmail($email);

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = [
            "id"    => (int)$user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"]
        ];
        header("Location: " . BASE_URL . "dashboard/index");
        exit;
    }

    $pesan = "Email atau password tidak sesuai.";
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <p class="error"><?= e($pesan) ?></p>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>auth/login">
    <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
    <table class="form">
        <tr>
            <td><label>Email</label></td>
            <td><input type="email" name="email" value="<?= e($email) ?>" required></td>
        </tr>
        <tr>
            <td><label>Password</label></td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Login</button></td>
        </tr>
    </table>
</form>
<p><a href="<?= BASE_URL ?>auth/register">Belum punya akun? Registrasi</a></p>
```

**Capture hasil**

![Form login](screenshots/08-login.png)
![Login gagal](screenshots/08-login-gagal.png)

---

### 9. Dashboard dan Logout

**Dashboard terproteksi (`module/dashboard/index.php`).** Route ini ada di `$protectedRoutes`, sehingga pengguna yang belum login dialihkan ke halaman login oleh router.

```php
<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>

<table class="form">
    <tr><td>Email</td><td>: <?= e($user["email"]) ?></td></tr>
    <tr><td>Role</td><td>: <?= e($user["role"]) ?></td></tr>
</table>

<p>
    <a href="<?= BASE_URL ?>barang/index">Data Barang</a> |
    <a href="<?= BASE_URL ?>profil/index">Profil</a>
</p>

<form method="post" action="<?= BASE_URL ?>auth/logout">
    <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
    <button type="submit">Logout</button>
</form>
```

**Logout (`module/auth/logout.php`).** Logout menghapus data session, menghapus cookie session, lalu menghentikan session. Karena logout mengubah *state*, prosesnya memakai **POST dengan token CSRF** (tombol Logout), bukan tautan biasa. Jika route dibuka lewat URL (GET), pengguna hanya dialihkan dan tidak di-logout.

```php
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "barang/index");
    exit;
}

Form::verify();

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header("Location: " . BASE_URL . "auth/login");
exit;
```

**Capture hasil**

![Dashboard setelah login](screenshots/09-dashboard.png)
![Halaman login setelah logout](screenshots/09-logout.png)
![Akses dashboard tanpa login dialihkan ke login](screenshots/09-akses-tanpa-login.png)

---

### 10. Menyesuaikan Navigasi dan Tampilan

Menu sidebar mengikuti status login. Menyembunyikan menu **bukan** pengganti pemeriksaan akses: perlindungan sebenarnya ada di router. `Auth.php` sudah dimuat oleh `index.php` sebelum `sidebar.php` disertakan.

**`template/sidebar.php`**

```php
<nav>
<?php if (Auth::check()): ?>
    <p class="user">Masuk sebagai:<br><strong><?= e(Auth::user()["nama"]) ?></strong> (<?= e(Auth::user()["role"]) ?>)</p>
    <a class="<?= $routeKey === 'dashboard/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>dashboard/index">Dashboard</a>
    <a class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/index">Daftar Barang</a>
    <a class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a>
    <a class="<?= $routeKey === 'profil/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>profil/index">Profil</a>
    <?php if (Auth::user()["role"] === "admin"): ?>
        <a class="<?= $routeKey === 'admin/kelola' ? 'active' : '' ?>" href="<?= BASE_URL ?>admin/kelola">Kelola User</a>
    <?php endif; ?>
    <form method="post" action="<?= BASE_URL ?>auth/logout">
        <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
        <button type="submit">Logout</button>
    </form>
<?php else: ?>
    <a class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/index">Daftar Barang</a>
    <a class="<?= $routeKey === 'auth/login' ? 'active' : '' ?>" href="<?= BASE_URL ?>auth/login">Login</a>
    <a class="<?= $routeKey === 'auth/register' ? 'active' : '' ?>" href="<?= BASE_URL ?>auth/register">Registrasi</a>
<?php endif; ?>
</nav>
```

**Tambahan pada `assets/css/style.css`** (gaya tetap hitam putih seperti Praktikum 10):

```css
input[type="email"] {
    font-family: inherit; font-size: 16px; color: #000;
    border: 1px solid #000; padding: 4px 6px; background: #fff;
}

nav .user {
    margin: 0 0 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid #000;
    font-size: 14px;
}
nav form { margin-top: 8px; }
```

**Capture hasil**

![Sidebar sebelum login](screenshots/10-sidebar-tamu.png)
![Sidebar setelah login](screenshots/10-sidebar-login.png)

---

### 11. Membatasi Aksi pada Modul Barang

Halaman tambah, ubah, dan hapus sudah dilindungi oleh router (`$protectedRoutes`). Agar tampilan konsisten, `module/barang/index.php` diperbarui: tautan **Tambah**, **Ubah**, dan tombol **Hapus** hanya tampil untuk pengguna yang sudah login. Pengguna tamu tetap dapat melihat daftar barang.

```php
<?php
$db     = new Database();
$barang = $db->getAllBarang();
$login  = Auth::check();
?>
<h2>Data Barang</h2>

<?php if ($login): ?>
    <p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>
<?php else: ?>
    <p><a href="<?= BASE_URL ?>auth/login">Login</a> untuk menambah, mengubah, atau menghapus data.</p>
<?php endif; ?>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <?php if ($login): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php foreach ($barang as $row): ?>
    <tr>
        <td>
            <?php if (!empty($row["gambar"])): ?>
                <img src="<?= BASE_URL ?>assets/img/<?= e(basename($row["gambar"])) ?>" alt="<?= e($row["nama"]) ?>">
            <?php endif; ?>
        </td>
        <td><?= e($row["nama"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td><?= e(formatRupiah($row["harga_beli"])) ?></td>
        <td><?= e(formatRupiah($row["harga_jual"])) ?></td>
        <td><?= e($row["stok"]) ?></td>
        <?php if ($login): ?>
        <td>
            <a href="<?= BASE_URL ?>barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>barang/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus barang ini?');">
                <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (!$barang): ?>
    <tr><td colspan="<?= $login ? 7 : 6 ?>">Belum ada data</td></tr>
    <?php endif; ?>
</table>
```

File `tambah.php`, `ubah.php`, dan `hapus.php` tidak berubah.

---

### 12. Halaman Profil dan Route Admin

**Profil (`module/profil/index.php`)** menampilkan nama, email, dan role dari session.

```php
<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table class="form">
    <tr><td>Nama</td><td>: <?= e($user["nama"]) ?></td></tr>
    <tr><td>Email</td><td>: <?= e($user["email"]) ?></td></tr>
    <tr><td>Role</td><td>: <?= e($user["role"]) ?></td></tr>
</table>
<p><a href="<?= BASE_URL ?>dashboard/index">Kembali ke dashboard</a></p>
```

**Kelola user (`module/admin/kelola.php`)** adalah route khusus role `admin`. Pemeriksaan role dilakukan oleh router lewat `$adminRoutes` dan `Auth::requireRole("admin")`, sehingga pengguna dengan role `user` menerima **403**.

```php
<?php
$db    = new Database();
$users = $db->getAllUsers();
?>
<h2>Kelola User</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td><?= e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?>
    <tr><td colspan="4">Belum ada data</td></tr>
    <?php endif; ?>
</table>
```

Role admin **tidak** tersedia pada form registrasi publik. Akun admin dibuat dengan mengubah role lewat phpMyAdmin (langkah 13.3).

**Capture hasil**

![Halaman profil](screenshots/12-profil.png)

---

### 13. Pengujian

#### 13.1 Skenario pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Registrasi dengan data kosong atau email tidak valid | Validasi server menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." |
| 5 | Registrasi valid | Data tersimpan, password berupa hash |
| 6 | Login dengan password salah | Login ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak |
| 11 | Akses route tidak terdaftar | Router menampilkan 404 |
| 12 | Role `user` membuka `admin/kelola` | Server menolak dengan 403 |
| 13 | Tamu membuka `barang/tambah` | Dialihkan ke login |
| 14 | Tamu membuka `barang/hapus` lewat URL | Dialihkan ke login, data tidak terhapus |
| 15 | Login lalu buka `auth/login` | Dialihkan ke dashboard |

#### 13.2 Pengujian hash password

Buka tabel `users` di phpMyAdmin. Kolom `password_hash` harus berisi hash (umumnya diawali `$2y$`), bukan password asli. Dua akun dengan password yang sama tetap menghasilkan hash berbeda, karena setiap hash memakai *salt* acak.

#### 13.3 Pengujian role

Daftarkan akun `admin@example.com` lewat halaman registrasi, lalu ubah rolenya di phpMyAdmin (tab **SQL**):

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
```

Perubahan role baru terbaca setelah **login ulang**, karena role disimpan di session saat login.

1. Login sebagai `user@example.com`, lalu buka `.../admin/kelola`. Hasilnya **403**.
2. Logout, lalu login sebagai `admin@example.com`. Menu **Kelola User** muncul dan `.../admin/kelola` menampilkan daftar user.

**Capture hasil**

![Akses admin ditolak (403)](screenshots/13-role-ditolak.png)
![Halaman kelola user oleh admin](screenshots/13-role-admin.png)

---

## Kendala dan Cara Mengatasinya

| Kendala | Penyebab | Solusi |
|---|---|---|
| *Headers already sent* saat redirect login | Ada output sebelum `header()` atau `session_start()` | Pastikan `session_start()` dan `ob_start()` ada di awal `index.php`, tanpa spasi atau BOM sebelum `<?php` |
| *Class Auth not found* | File belum dimuat | Tambahkan `require_once __DIR__ . "/class/Auth.php";` di `index.php` |
| Login selalu gagal | Kolom `password_hash` kosong atau akun dibuat sebelum perubahan skema | Hapus akun lama, lalu daftar ulang lewat halaman registrasi |
| Insert user lama gagal setelah ALTER | Kolom `password_hash` kini wajib diisi | Buat akun lewat registrasi, jangan memakai `user.php` dari Praktikum 10 |
| *Token CSRF tidak valid* | Sesi habis atau halaman lama dibuka ulang | Muat ulang halaman, lalu kirim form lagi |
| Dashboard tetap terbuka setelah logout | Route tidak dilindungi atau session belum dihapus | Periksa `$protectedRoutes` dan pastikan logout dijalankan lewat tombol (POST) |
| 403 untuk semua akun | Role di session tidak sesuai | Periksa kolom `role` di database, lalu login ulang |
| Role admin tidak berlaku setelah `UPDATE` | Role lama masih tersimpan di session | Logout, lalu login kembali |
| 404 pada route `auth/...` | Route belum terdaftar atau `RewriteBase` salah | Periksa whitelist `$routes`, `RewriteBase`, dan `mod_rewrite` |

---

## Pertanyaan Pemahaman

1. **Autentikasi** memastikan identitas pengguna (siapa dia), misalnya memeriksa email dan password. **Otorisasi** menentukan hak akses pengguna yang sudah terautentikasi (apa yang boleh dilakukan), misalnya hanya admin yang boleh membuka halaman kelola user.
2. Password tidak boleh disimpan sebagai teks biasa karena jika database bocor, semua password langsung terbaca dan dapat dipakai di layanan lain. Hash bersifat satu arah sehingga password asli sulit dipulihkan.
3. `password_hash()` mengubah password menjadi hash (dipakai saat registrasi), sedangkan `password_verify()` memeriksa apakah password yang diketik cocok dengan hash tersimpan (dipakai saat login).
4. `session_start()` memulai atau melanjutkan session dan mengirim cookie session ID. Fungsi ini harus dipanggil sebelum output apa pun, karena cookie dikirim lewat header HTTP, dan header tidak dapat dikirim setelah output dimulai.
5. `session_regenerate_id(true)` mengganti session ID setelah login untuk mencegah *session fixation*, yaitu penyerang yang sudah mengetahui session ID sebelum login lalu memakainya setelah korban login. Parameter `true` menghapus session lama.
6. Data yang layak disimpan ke session adalah data identitas yang diperlukan dan tidak sensitif: `id`, `nama`, `email`, dan `role`. Password dan hash tidak boleh disimpan.
7. Pemeriksaan di sisi server wajib karena semua yang ada di browser dapat diubah atau dilewati. Pengguna dapat langsung mengetik URL dashboard, sehingga hanya pemeriksaan di server yang benar-benar menolak akses.
8. Menyembunyikan menu hanya mengatur tampilan, sedangkan route masih dapat dibuka jika URL-nya diketahui. Membatasi akses route berarti server menolak permintaan dari pengguna yang tidak berhak, apa pun cara mereka mengaksesnya.
9. Jika role bisa dipilih bebas saat registrasi publik, siapa pun dapat mendaftar sebagai admin dan mendapat hak akses tertinggi. Karena itu role ditetapkan di server (`user`), dan admin dibuat lewat jalur terpisah seperti phpMyAdmin.
10. **Alur login hingga dashboard:** pengguna mengisi form login dan mengirim POST. Server memeriksa token CSRF, lalu mencari akun berdasarkan email dengan *prepared statement*. `password_verify()` mencocokkan password dengan hash. Jika cocok, `session_regenerate_id(true)` dipanggil, data pengguna disimpan ke `$_SESSION["user"]`, dan pengguna dialihkan ke `dashboard/index`. Router memeriksa `Auth::requireLogin()`, lalu template dan modul dashboard ditampilkan dengan data dari session.
