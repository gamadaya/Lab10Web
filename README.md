# Praktikum 10 PHP OOP dan Framework Modular

Repository ini disusun untuk memenuhi tugas **Praktikum 10 - PHP OOP dan Framework Modular** pada mata kuliah Pemrograman Web. Praktikum ini membahas class dan object, class library (`Form`, `Database`), serta kerangka aplikasi modular dengan *front controller*, routing, template, dan URL rewrite. Hasil akhirnya adalah aplikasi CRUD Data Barang (lanjutan Praktikum 8 dan 9) yang dibangun dengan struktur OOP.

**Identitas Mahasiswa:**
- **Nama:** Gama Daya Laksana
- **NIM:** 312510051
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

---

## Deskripsi Project

Aplikasi terdiri dari dua bagian:

1. **Latihan OOP** di root `lab10_php_oop/`: class `Mobil`, class `Mahasiswa`, pengujian class `Form`, dan pengujian class `Database` (tabel `users`).
2. **Aplikasi CRUD modular** (`index.php` sebagai *front controller*): modul `barang` yang memakai class `Form`, `Database`, dan `Upload`, dengan template bersama dan URL ringkas lewat `.htaccess`.

## Tujuan

1. Memahami konsep dasar OOP pada PHP: class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new`.
3. Membuat class library yang dapat dipakai ulang, yaitu `Form` dan `Database`.
4. Menggunakan `Form` untuk menghasilkan field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class `Database`.
6. Menyusun aplikasi dengan direktori `class`, `module`, `template`, dan konfigurasi.
7. Menerapkan *front controller*, routing, halaman 404, dan URL rewrite melalui `.htaccess`.

## Kebutuhan Perangkat

- XAMPP (Apache dengan `mod_rewrite`, MySQL/MariaDB, PHP 7.4 atau lebih baru).
- Browser web.
- Visual Studio Code atau editor kode sejenis.

## Instalasi dan Cara Menjalankan

1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Buka **XAMPP Control Panel**, lalu *Start* **Apache** dan **MySQL**.
3. Buat database dan tabel (lihat bagian **Konfigurasi Database** di bawah).
4. Pastikan folder `lab10_php_oop/assets/img/` ada (dipakai untuk gambar barang).
5. Sesuaikan `RewriteBase` pada `.htaccess` dengan lokasi folder Anda. Contoh untuk `http://localhost/Lab10Web/lab10_php_oop/`:
   ```apache
   RewriteBase /Lab10Web/lab10_php_oop/
   ```
6. Buka `http://localhost/Lab10Web/lab10_php_oop/` di browser.

## Konfigurasi Database

Buka `http://localhost/phpmyadmin/`, buka tab **SQL**, lalu jalankan:

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;

-- Tabel untuk latihan class Database
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tabel untuk aplikasi CRUD (sama seperti Praktikum 8)
CREATE TABLE data_barang (
    id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(50),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT(4)
);

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
VALUES ('Elektronik', 'HP Samsung Android', 'hp_samsung.jpg', 2000000, 2400000, 5),
       ('Elektronik', 'HP Xiaomi Android', 'hp_xiaomi.jpg', 1000000, 1400000, 5),
       ('Elektronik', 'HP OPPO Android', 'hp_oppo.jpg', 1800000, 2300000, 5);
```

Kredensial koneksi diatur di `config.php` (host `localhost`, user `root`, password kosong, database `latihan_oop`). Jangan mengunggah kredensial database produksi ke repository publik.

## Struktur Direktori

```text
Lab10Web/
├── lab10_php_oop/
│   ├── .htaccess                 # Aturan URL rewrite
│   ├── config.php                # Konfigurasi koneksi database
│   ├── index.php                 # Front controller + router
│   ├── mobil.php                 # Latihan class Mobil
│   ├── mahasiswa.php             # Latihan 1: class Mahasiswa
│   ├── form_input.php            # Latihan 2: penggunaan class Form
│   ├── terima.php                # Latihan 2: penerima data POST
│   ├── tes_koneksi.php           # Latihan 3: uji koneksi Database
│   ├── user.php                  # Latihan 3: insert, read, delete users
│   ├── class/
│   │   ├── Database.php          # Class library database (MySQLi)
│   │   ├── Form.php              # Class library form dinamis
│   │   └── Upload.php            # Class bantu unggah gambar
│   ├── module/
│   │   └── barang/
│   │       ├── index.php         # Daftar barang (Read)
│   │       ├── tambah.php        # Tambah barang (Create)
│   │       ├── ubah.php          # Ubah barang (Update)
│   │       └── hapus.php         # Hapus barang (Delete)
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   └── footer.php
│   └── assets/
│       ├── css/style.css
│       └── img/                  # Gambar barang
├── screenshots/                  # Capture hasil praktikum
└── README.md
```

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama aplikasi dan pengelola routing |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang digunakan kembali |
| `module/` | Halaman/fitur yang dikelompokkan per modul |
| `template/` | Komponen layout bersama (header, sidebar, footer) |
| `.htaccess` | Aturan URL rewrite pada Apache |

## Daftar Route

URL berbentuk `/Lab10Web/lab10_php_oop/<modul>/<halaman>`.

| Route | File yang dimuat | Fungsi |
|---|---|---|
| `barang/index` (default) | `module/barang/index.php` | Menampilkan data barang |
| `barang/tambah` | `module/barang/tambah.php` | Form dan proses tambah barang |
| `barang/ubah?id=...` | `module/barang/ubah.php` | Form dan proses ubah barang |
| `barang/hapus` | `module/barang/hapus.php` | Proses hapus barang (hanya POST) |
| route lain | pesan 404 | Halaman tidak ditemukan (status HTTP 404) |

---

## Langkah-langkah Praktikum

### 1. Persiapan

Buat folder `lab10_php_oop` di dalam `Lab10Web` (di `htdocs`), lalu buat database dan tabel seperti pada bagian **Konfigurasi Database**. Pastikan Apache dan MySQL sudah *running*.

---

### 2. Class dan Object: Class `Mobil`

**Class** adalah cetak biru, sedangkan **object** adalah hasil `new` dari class itu. Class `Mobil` memiliki property `warna`, `merk`, `harga` (private), *constructor* dengan nilai default, serta method `gantiWarna()` dan `tampilkanInfo()`. `$mobilA` dan `$mobilB` adalah dua object berbeda, sehingga perubahan pada satu object tidak mengubah object lainnya.

**`mobil.php`**

```php
<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

echo "<h3>Mobil pertama</h3>";
$mobilA->tampilkanInfo();

$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3>";
$mobilA->tampilkanInfo();

echo "<h3>Mobil kedua</h3>";
$mobilB->tampilkanInfo();
?>
```

**Capture hasil**

![Class Mobil](screenshots/02-mobil.png)

---

### 3. Visibility dan Latihan 1: Class `Mahasiswa`

| Visibility | Akses | Kegunaan |
|---|---|---|
| `public` | Dari luar dan dalam class | Method yang disediakan untuk pemanggil |
| `private` | Hanya dari class yang mendeklarasikannya | Property internal |
| `protected` | Dari class itu sendiri dan turunannya | Komponen untuk pewarisan |

Pada `Mobil` dan `Mahasiswa`, property dibuat `private` agar perubahan hanya dilakukan lewat method yang disediakan class.

**`mahasiswa.php`**

```php
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510051", "Gama Daya Laksana", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510052", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510053", "Siti Aminah", "Manajemen");

echo "<h3>Sebelum perubahan</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Hanya object pertama yang diubah
$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah mhs1 diubah</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
```

**Pembuktian:** setelah `$mhs1->ubahProgramStudi(...)`, hanya data `$mhs1` yang berubah, sedangkan `$mhs2` dan `$mhs3` tetap. Artinya setiap object bersifat independen.

**Capture hasil**

![Class Mahasiswa](screenshots/03-mahasiswa.png)

---

### 4. Class Library dan Modularisasi

Class library adalah pustaka berisi class yang dapat dipakai banyak file. File class hanya berisi deklarasi class, sehingga **tidak menampilkan apa-apa** ketika dibuka langsung di browser. Untuk memakainya, muat file dengan `require_once`, lalu buat object.

```php
<?php
require_once __DIR__ . '/class/Form.php';
$form = new Form("simpan.php", "Simpan Data");
?>
```

`require_once` mencegah class dimuat berulang (*Cannot redeclare class*), dan `__DIR__` membentuk path berdasarkan lokasi file saat ini.

---

### 5. Membangun Class `Form` Dinamis

Class `Form` menyimpan daftar field lalu menampilkannya dengan `displayForm()`. Tipe yang didukung: `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, ditambah `date`, `number`, dan `file` untuk kebutuhan latihan dan aplikasi CRUD.

Pengembangan dari contoh modul:
- Parameter kelima `$extra` untuk nilai default (`value`) dan atribut `required`.
- Method `addHidden()` untuk field tersembunyi (misalnya token CSRF dan `id`).
- Method statis `token()` dan `verify()` untuk perlindungan CSRF.
- Atribut `enctype="multipart/form-data"` otomatis ditambahkan bila ada field `file`.
- Semua nilai yang dicetak di-*escape* dengan `htmlspecialchars`.

**`class/Form.php`**

```php
<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $action;
    private $submit;
    private $hasFile = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";
        if ($type === "file") $this->hasFile = true;

        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "value"    => $extra["value"] ?? "",
            "required" => !empty($extra["required"])
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        $enctype = $this->hasFile ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';

        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }

        echo '<table class="form">';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $field["value"];
            $req   = $field["required"] ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $dipilih, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;

                case "number":
                    echo '<input type="number" min="0" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }

    /* ---------- Perlindungan CSRF ---------- */
    public static function token()
    {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function verify()
    {
        $token = $_POST["csrf"] ?? "";
        if (!is_string($token) || empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $token)) {
            http_response_code(403);
            exit("Token CSRF tidak valid.");
        }
    }
}
?>
```

**Alur penggunaan:** muat file class, buat object `new Form(action, teks tombol)`, tambahkan field dengan `addField()`, lalu tampilkan dengan `displayForm()`.

**Capture hasil**

![Isi class Form di VS Code](screenshots/05-form-class.png)

---

### 6. Menggunakan Class `Form` dan Latihan 2

`form_input.php` membuat form mahasiswa dengan semua tipe input. Pada Latihan 2 ditambahkan field **tanggal lahir** (`date`), atribut **`required`**, dan **nilai default** untuk radio, select, checkbox, dan textarea. Data dikirim ke `terima.php`.

**`form_input.php`**

```php
<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["value" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], ["value" => ["Coding"]]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Bekasi, Jawa Barat"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
```

**`terima.php`** (menampilkan kembali data dengan *escaping* HTML)

```php
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

function ambil($kunci) {
    $nilai = $_POST[$kunci] ?? "";
    return is_string($nilai) ? trim($nilai) : "";
}

$hobi = (isset($_POST["hobi"]) && is_array($_POST["hobi"])) ? $_POST["hobi"] : [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><td>Nama</td><td><?= e(ambil("nama")) ?></td></tr>
    <tr><td>Email</td><td><?= e(ambil("email")) ?></td></tr>
    <tr><td>Password</td><td>(tidak ditampilkan)</td></tr>
    <tr><td>Tanggal Lahir</td><td><?= e(ambil("tgl_lahir")) ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= e(ambil("jenis_kelamin")) ?></td></tr>
    <tr><td>Agama</td><td><?= e(ambil("agama")) ?></td></tr>
    <tr><td>Hobi</td><td><?= e(implode(", ", array_map("strval", $hobi))) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br(e(ambil("alamat"))) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali</a></p>
</body>
</html>
```

**Pengujian:** setiap jenis input dicoba, termasuk checkbox dengan beberapa pilihan (nilainya dikirim sebagai array `hobi[]`). Input berisi tag HTML tampil sebagai teks biasa, bukan dijalankan sebagai markup.

**Capture hasil**

![Form input mahasiswa](screenshots/06-form-input.png)
![Data yang diterima](screenshots/06-form-hasil.png)

---

### 7. Konfigurasi dan Class `Database`

Class `Database` mengelola koneksi dan operasi data memakai MySQLi. Konfigurasi dipisahkan ke `config.php` agar kredensial mudah diganti tanpa mengubah class.

Pengembangan dari contoh modul:
- Seluruh query yang menerima input memakai ***prepared statement***, sehingga nilai input tidak digabung langsung ke string SQL (mencegah SQL injection).
- Tiga method bantu (`fetchAll`, `fetchOne`, `execute`) dipakai ulang oleh semua operasi.
- Detail error hanya ditulis ke log (`error_log`), pengguna hanya melihat pesan umum.
- Method `query()` tetap tersedia, tetapi hanya untuk SQL tetap tanpa input pengguna.

**`config.php`**

```php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
?>
```

**`class/Database.php`**

```php
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /** Hanya untuk SQL tetap tanpa input pengguna. */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Menjalankan prepared statement. Mengembalikan statement atau false. */
    private function run($sql, $types = "", $params = [])
    {
        try {
            $stmt = $this->conn->prepare($sql);
            if ($types !== "") {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        if ($stmt === false) return [];
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    /** Mengembalikan jumlah baris terpengaruh, atau false jika gagal. */
    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        if ($stmt === false) return false;
        $jumlah = $stmt->affected_rows;
        $stmt->close();
        return $jumlah;
    }

    /* ---------- Tabel users (Latihan 3) ---------- */
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute(
            "INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]
        ) !== false;
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]) > 0;
    }

    /* ---------- Tabel data_barang (aplikasi CRUD) ---------- */
    public function getAllBarang()
    {
        return $this->fetchAll("SELECT * FROM data_barang ORDER BY id_barang");
    }

    public function getBarang($id)
    {
        return $this->fetchOne("SELECT * FROM data_barang WHERE id_barang = ?", "i", [$id]);
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        return $this->execute(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)",
            "ssddis", [$nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar]
        ) !== false;
    }

    /** $gambar bernilai null = pertahankan gambar lama. */
    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        return $this->execute(
            "UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?,
             stok = ?, gambar = COALESCE(?, gambar) WHERE id_barang = ?",
            "ssddisi", [$nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id]
        ) !== false;
    }

    public function deleteBarang($id)
    {
        return $this->execute("DELETE FROM data_barang WHERE id_barang = ?", "i", [$id]) > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
```

---

### 8. Menguji Koneksi dan Latihan 3

**Menguji koneksi (`tes_koneksi.php`)**

```php
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
```

**Latihan 3 (`user.php`)** menggabungkan class `Form` dan `Database`: menambah user, menampilkan seluruh user, dan menghapus user, lengkap dengan pesan berhasil/gagal. Pemrosesan POST dilakukan di halaman ini agar setiap class hanya bertanggung jawab pada tugasnya (`Form` membuat elemen input, `Database` menyimpan data).

```php
<?php
session_start();
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        Form::verify();

        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int)$_POST["hapus_id"])
                ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama  = trim(is_string($_POST["nama"] ?? null) ? $_POST["nama"] : "");
            $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email)
                    ? "Data berhasil disimpan." : "Data gagal disimpan (email mungkin sudah terdaftar).";
            }
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat memproses data.";
}

$form = new Form("", "Simpan Pengguna");
$form->addHidden("csrf", Form::token());
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data User (OOP)</title></head>
<body>
<h2>Form Input User (OOP)</h2>
<p><?= e($pesan) ?></p>
<?php $form->displayForm(); ?>

<h2>Daftar User</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= e($u["id"]) ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" onsubmit="return confirm('Hapus user ini?');">
                <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?>
    <tr><td colspan="4">Belum ada data</td></tr>
    <?php endif; ?>
</table>
</body>
</html>
```

**Mengapa input tidak boleh langsung digabung ke string SQL?** Karena penyerang dapat menyisipkan potongan SQL melalui input (SQL injection), misalnya `' OR '1'='1`, sehingga query berubah makna. Pada *prepared statement*, struktur SQL dikirim terpisah dari nilainya, sehingga nilai input selalu diperlakukan sebagai data, bukan perintah.

**Uji input khusus:** nama `O'Brien` dan `Budi "Si" Santoso` harus tersimpan apa adanya tanpa error.

**Capture hasil**

![Koneksi database berhasil](screenshots/08-koneksi-berhasil.png)
![Operasi user: tambah, daftar, hapus](screenshots/08-user-crud.png)

---

### 9. Class `Upload`

Class kecil untuk menyimpan gambar barang. Hanya ekstensi gambar yang diterima, nama file dibersihkan dan diberi awalan waktu agar tidak bentrok, dan yang disimpan di database hanya **nama file**.

**`class/Upload.php`**

```php
<?php
class Upload
{
    /** Mengembalikan nama file tersimpan, atau null jika tidak ada/ gagal. */
    public static function gambar($file)
    {
        if (!is_array($file) || !isset($file["error"]) || $file["error"] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"], true)) {
            return null;
        }

        $nama   = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', "_", basename($file["name"]));
        $tujuan = dirname(__DIR__) . "/assets/img/" . $nama;

        return move_uploaded_file($file["tmp_name"], $tujuan) ? $nama : null;
    }
}
?>
```

---

### 10. Membangun Kerangka Aplikasi Modular

Proyek CRUD sebelumnya disalin ke `lab10_php_oop`, lalu dikelompokkan menjadi `class/`, `module/`, `template/`, dan `assets/` sesuai struktur direktori di atas. Setiap request masuk lewat `index.php`; router memilih modul dan halaman, template membungkus konten.

**Template**

`template/header.php`

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
    <p>Data Barang dengan OOP, Template, dan Routing</p>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
    <div class="flash <?= e($_SESSION["flash"]["tipe"]) ?>"><?= e($_SESSION["flash"]["pesan"]) ?></div>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
```

`template/sidebar.php`

```php
<nav>
    <a class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/index">Daftar Barang</a>
    <a class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a>
</nav>
```

`template/footer.php`

```php
</main>
</div>
</body>
</html>
```

**`assets/css/style.css`** (tampilan laporan: latar putih, teks hitam)

```css
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: "Times New Roman", Times, serif;
    font-size: 16px;
    line-height: 1.5;
    background: #fff;
    color: #000;
}

header {
    max-width: 1000px;
    margin: 0 auto;
    padding: 24px 40px 12px;
    text-align: center;
    border-bottom: 3px double #000;
}
header h1 { margin: 0 0 4px; font-size: 24px; text-transform: uppercase; }
header p  { margin: 0; }

.layout {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px 40px 32px;
    display: flex;
    gap: 24px;
}

nav { width: 180px; padding-right: 16px; border-right: 1px solid #000; }
nav a { display: block; padding: 4px 0; color: #000; text-decoration: none; }
nav a:hover { text-decoration: underline; }
nav a.active { font-weight: bold; text-decoration: underline; }

main { flex: 1; min-width: 0; }
h2 { font-size: 18px; border-bottom: 1px solid #000; padding-bottom: 4px; }
a { color: #000; }

table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: middle; }
th { text-align: center; }
table img { width: 80px; height: 80px; object-fit: cover; }
table.form { width: auto; }
table.form td, table.form th { border: 0; }

.flash { padding: 8px 12px; margin-bottom: 14px; border: 1px solid #000; }
.flash.sukses { border-left: 6px solid #000; }
.flash.gagal  { border-left: 6px double #000; }
.error { font-weight: bold; }

input[type="text"], input[type="number"], input[type="date"],
input[type="password"], select, textarea {
    font-family: inherit; font-size: 16px; color: #000;
    border: 1px solid #000; padding: 4px 6px; background: #fff;
}
button {
    font-family: inherit; font-size: 15px; color: #000;
    background: #fff; border: 1px solid #000; padding: 4px 12px; cursor: pointer;
}
button:hover { background: #eee; }

@media (max-width: 640px) {
    .layout { flex-direction: column; padding: 16px; }
    nav { width: auto; border-right: 0; border-bottom: 1px solid #000; padding: 0 0 8px; }
}
```

**Capture hasil**

![Struktur direktori](screenshots/10-struktur-direktori.png)
![Tampilan template](screenshots/10-template.png)

---

### 11. Front Controller, Routing, dan URL Rewrite

**`.htaccess`** meneruskan semua URL yang bukan file atau folder asli ke `index.php`, sehingga URL tidak perlu memuat `index.php`. `QSA` mempertahankan query string (misalnya `?id=3`).

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /Lab10Web/lab10_php_oop/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

`RewriteBase` harus sama dengan lokasi folder project. Pastikan `mod_rewrite` aktif dan Apache mengizinkan `.htaccess` (`AllowOverride All`).

**`index.php`** membaca `PATH_INFO`, memecahnya menjadi segmen modul dan halaman, lalu mencocokkannya dengan **whitelist route**. Path file tidak pernah dibentuk langsung dari input URL. Route yang tidak terdaftar menghasilkan status **404**. `ob_start()` dipakai agar modul dapat melakukan redirect (`header('Location: ...')`) setelah header HTML dimuat.

```php
<?php
session_start();
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Upload.php";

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
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php"
];

$routeKey = $module . "/" . $page;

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

**Capture hasil**

![Route barang/index](screenshots/11-route-index.png)

---

### 12. Pengujian Routing

| URL | Hasil yang diharapkan |
|---|---|
| `/Lab10Web/lab10_php_oop/` | Mengarah ke route default, daftar barang tampil |
| `/Lab10Web/lab10_php_oop/barang/index` | Daftar barang tampil |
| `/Lab10Web/lab10_php_oop/barang/tambah` | Form tambah barang tampil |
| `/Lab10Web/lab10_php_oop/barang/ubah?id=1` | Form ubah barang tampil dengan data lama |
| `/Lab10Web/lab10_php_oop/admin/rahasia` | Halaman 404 |

Jika URL tidak terbaca, periksa `RewriteBase`, `mod_rewrite`, `AllowOverride`, dan nilai `PATH_INFO`.

**Capture hasil**

![Route tambah](screenshots/12-route-tambah.png)
![Route tidak dikenal (404)](screenshots/12-route-404.png)

---

### 13. Modul Barang (CRUD)

Halaman CRUD dikelompokkan di `module/barang/`. Semua formulir dibuat dengan class `Form`, semua operasi data lewat class `Database`, dan gambar lewat class `Upload`. Aksi hapus memakai metode **POST** dengan token CSRF.

#### 13.1 Read: `module/barang/index.php`

```php
<?php
$db     = new Database();
$barang = $db->getAllBarang();
?>
<h2>Data Barang</h2>
<p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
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
        <td>
            <a href="<?= BASE_URL ?>barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>barang/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus barang ini?');">
                <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$barang): ?>
    <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
</table>
```

**Capture hasil**

![Daftar barang](screenshots/13-barang-list.png)

#### 13.2 Create: `module/barang/tambah.php`

Input divalidasi di server dan isian tidak hilang bila ada kesalahan.

```php
<?php
$errors = [];
$input  = ["nama" => "", "kategori" => "Komputer", "harga_jual" => "", "harga_beli" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    foreach ($input as $kunci => $default) {
        $input[$kunci] = (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? trim($_POST[$kunci]) : "";
    }

    if ($input["nama"] === "")                                $errors[] = "Nama barang wajib diisi.";
    if (!array_key_exists($input["kategori"], $daftarKategori)) $errors[] = "Kategori tidak valid.";
    if (!is_numeric($input["harga_jual"]) || $input["harga_jual"] < 0) $errors[] = "Harga jual harus berupa angka.";
    if (!is_numeric($input["harga_beli"]) || $input["harga_beli"] < 0) $errors[] = "Harga beli harus berupa angka.";
    if (!ctype_digit($input["stok"]))                         $errors[] = "Stok harus berupa bilangan bulat.";

    if (!$errors) {
        $gambar = Upload::gambar($_FILES["file_gambar"] ?? []);
        $db     = new Database();

        if ($db->insertBarang(
            $input["nama"], $input["kategori"],
            (float)$input["harga_jual"], (float)$input["harga_beli"],
            (int)$input["stok"], $gambar
        )) {
            $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil ditambahkan."];
            header("Location: " . BASE_URL . "barang/index");
            exit;
        }
        $errors[] = "Gagal menyimpan data.";
    }
}

$form = new Form(BASE_URL . "barang/tambah", "Simpan");
$form->addHidden("csrf", Form::token());
$form->addField("nama", "Nama Barang", "text", [], ["value" => $input["nama"], "required" => true]);
$form->addField("kategori", "Kategori", "select", $daftarKategori, ["value" => $input["kategori"]]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $input["harga_jual"], "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $input["harga_beli"], "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $input["stok"], "required" => true]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Tambah Barang</h2>
<?php foreach ($errors as $pesan): ?>
    <p class="error"><?= e($pesan) ?></p>
<?php endforeach; ?>
<?php $form->displayForm(); ?>
```

**Capture hasil**
![Data setelah ditambah](screenshots/13-barang-tambah-hasil.png)

#### 13.3 Update: `module/barang/ubah.php`

Data lama dibaca berdasarkan `id`, lalu dimasukkan ke form sebagai nilai awal. Jika tidak ada file gambar baru, gambar lama dipertahankan (`COALESCE` pada method `updateBarang`).

```php
<?php
$db = new Database();
$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$data = $db->getBarang($id);

if (!$data) {
    http_response_code(404);
    echo "<h2>Data tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . 'barang/index">Kembali</a></p>';
    return;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    foreach (["nama", "kategori", "harga_jual", "harga_beli", "stok"] as $kunci) {
        $data[$kunci] = (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? trim($_POST[$kunci]) : "";
    }

    if ($data["nama"] === "")                                  $errors[] = "Nama barang wajib diisi.";
    if (!array_key_exists($data["kategori"], $daftarKategori)) $errors[] = "Kategori tidak valid.";
    if (!is_numeric($data["harga_jual"]) || $data["harga_jual"] < 0) $errors[] = "Harga jual harus berupa angka.";
    if (!is_numeric($data["harga_beli"]) || $data["harga_beli"] < 0) $errors[] = "Harga beli harus berupa angka.";
    if (!ctype_digit($data["stok"]))                           $errors[] = "Stok harus berupa bilangan bulat.";

    if (!$errors) {
        $gambar = Upload::gambar($_FILES["file_gambar"] ?? []);   // null = pakai gambar lama

        if ($db->updateBarang(
            $id, $data["nama"], $data["kategori"],
            (float)$data["harga_jual"], (float)$data["harga_beli"],
            (int)$data["stok"], $gambar
        )) {
            $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil diubah."];
            header("Location: " . BASE_URL . "barang/index");
            exit;
        }
        $errors[] = "Gagal mengubah data.";
    }
}

$form = new Form(BASE_URL . "barang/ubah?id=" . $id, "Simpan");
$form->addHidden("csrf", Form::token());
$form->addHidden("id", $id);
$form->addField("nama", "Nama Barang", "text", [], ["value" => $data["nama"], "required" => true]);
$form->addField("kategori", "Kategori", "select", $daftarKategori, ["value" => $data["kategori"]]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $data["harga_jual"], "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $data["harga_beli"], "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $data["stok"], "required" => true]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Ubah Barang</h2>
<?php foreach ($errors as $pesan): ?>
    <p class="error"><?= e($pesan) ?></p>
<?php endforeach; ?>
<?php $form->displayForm(); ?>
```

**Capture hasil**

![Data setelah diubah](screenshots/13-barang-ubah-hasil.png)

#### 13.4 Delete: `module/barang/hapus.php`

Penghapusan hanya diproses lewat **POST** dengan token CSRF yang valid. Jika dibuka lewat URL biasa (GET), data tidak dihapus.

```php
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Penghapusan hanya dapat dilakukan lewat tombol Hapus."];
    header("Location: " . BASE_URL . "barang/index");
    exit;
}

Form::verify();

$db = new Database();
if ($db->deleteBarang((int)($_POST["id"] ?? 0))) {
    $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil dihapus."];
} else {
    $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Barang tidak ditemukan atau gagal dihapus."];
}

header("Location: " . BASE_URL . "barang/index");
exit;
```

**Capture hasil**

![Data setelah dihapus](screenshots/13-barang-hapus-hasil.png)

---

### 14. Alur Kerja Aplikasi

```text
Browser
   |
   | Request: /Lab10Web/lab10_php_oop/barang/tambah
   v
Apache + .htaccess  (rewrite ke index.php/barang/tambah)
   |
   v
index.php (Front Controller / Router)
   |
   +----> Memuat class library (Database, Form, Upload)
   +----> Memilih route barang/tambah (whitelist)
   +----> template/header.php (+ sidebar.php)
   +----> module/barang/tambah.php
   |          +----> Form.php      (membuat form)
   |          +----> Database.php  (menyimpan data)
   |          +----> Upload.php    (menyimpan gambar)
   +----> template/footer.php
   |
   v
Response HTML ke Browser
```

---

### 15. Pengujian CRUD

| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `barang/index` | Tiga data awal tampil di tabel |
| 2 | Tambah barang dengan gambar | Data masuk, gambar tampil, pesan sukses muncul |
| 3 | Tambah barang dengan kolom kosong | Pesan kesalahan tampil, isian tidak hilang |
| 4 | Tambah barang bernama `Kabel "USB" O'Brien` | Tersimpan apa adanya tanpa error SQL |
| 5 | Ubah data tanpa memilih gambar baru | Data berubah, gambar lama tetap |
| 6 | Ubah data dengan gambar baru | Data dan gambar berubah |
| 7 | Hapus barang | Konfirmasi muncul, data hilang, pesan sukses tampil |
| 8 | Buka `barang/hapus` langsung lewat URL | Data tidak terhapus, muncul pesan gagal |
| 9 | Buka `barang/ubah?id=99999` | Pesan "Data tidak ditemukan" (404) |
| 10 | Buka `admin/rahasia` | Halaman 404 |

---

## Kendala dan Cara Mengatasinya

| Kendala | Penyebab | Solusi |
|---|---|---|
| *Class not found* | File class belum dimuat atau path salah | Periksa `require_once` dan gunakan `__DIR__` |
| *Cannot redeclare class* | Class dimuat lebih dari sekali | Gunakan `require_once` |
| Koneksi database gagal | Konfigurasi salah atau MySQL mati | Periksa `config.php` dan *Start* MySQL di XAMPP |
| *Unknown table/column* | Skema tidak sesuai query | Cocokkan nama tabel dan kolom, pastikan database `latihan_oop` sudah dibuat |
| URL ringkas menghasilkan 404 dari Apache | `RewriteBase` salah atau `mod_rewrite` belum aktif | Samakan `RewriteBase` dengan lokasi folder, periksa konfigurasi Apache |
| 404 dari router | Route belum terdaftar | Periksa segmen URL dan daftar `$routes` |
| CSS tidak tampil | Path aset relatif bergeser mengikuti URL | Gunakan `BASE_URL` pada path aset |
| *Headers already sent* saat redirect | Header HTML sudah terkirim sebelum `header('Location')` | Tambahkan `ob_start()` di awal `index.php` |
| Token CSRF tidak valid | Sesi belum dimulai atau halaman lama dibuka ulang | Pastikan `session_start()` dipanggil, lalu muat ulang halaman |
| Gambar tidak tampil | Folder `assets/img/` belum dibuat atau nama file tidak cocok | Buat folder dan samakan nama file |

---

## Pertanyaan Pemahaman

1. **Class dan object:** class adalah cetak biru yang mendefinisikan property dan method, sedangkan object adalah hasil `new` dari class itu. Contoh: `Mobil` adalah class, `$mobilA = new Mobil()` adalah object.
2. **Constructor** (`__construct()`) berfungsi memberi nilai awal pada object. Method ini dijalankan otomatis saat object dibuat dengan `new`.
3. **Visibility:** `public` dapat diakses dari mana saja, `private` hanya dari class yang mendeklarasikannya, dan `protected` dari class itu sendiri serta class turunannya.
4. **`$this`** adalah referensi ke object yang sedang menjalankan method, sehingga method dapat mengakses property dan method milik object itu.
5. File class hanya berisi **deklarasi** (cetak biru), bukan perintah yang menampilkan sesuatu. Halaman baru dihasilkan ketika class dimuat dan object dibuat serta dipanggil methodnya.
6. **Alur class Form:** muat file `Form.php` dengan `require_once`, buat object `new Form(action, tombol)`, tambahkan field dengan `addField()`, lalu panggil `displayForm()` untuk menampilkannya.
7. **Class Database** bertanggung jawab atas koneksi ke database dan operasi data (membaca, menambah, mengubah, menghapus).
8. Konfigurasi dipisahkan agar kredensial mudah diganti per lingkungan tanpa mengubah kode class, dan agar file konfigurasi tidak ikut diunggah ke repository publik.
9. **Module** berisi fitur atau halaman aplikasi (isi konten), sedangkan **template** berisi komponen layout bersama seperti header, sidebar, dan footer.
10. **`index.php` sebagai front controller** adalah satu-satunya pintu masuk. Ia memuat class, membaca URL, memilih route, memasang template, dan memuat modul yang sesuai.
11. `.htaccess` memakai `RewriteCond` untuk memastikan permintaan bukan file atau folder asli, lalu `RewriteRule` mengirim URL ke `index.php/<path>`, sehingga path terbaca sebagai `PATH_INFO`.
12. **Whitelist route** memastikan hanya halaman terdaftar yang dapat dimuat, sehingga input URL tidak dapat dipakai untuk memanggil file sembarangan.
13. **SQL injection** terjadi ketika input pengguna disisipkan langsung ke string SQL sehingga bisa mengubah makna query. *Prepared statement* mengirim struktur SQL dan nilai secara terpisah, sehingga nilai selalu diperlakukan sebagai data.
14. **Alur request:** browser mengirim request, Apache menerapkan rewrite ke `index.php`, router membaca path dan memilih route dari whitelist, template header dimuat, modul dijalankan (memakai class Form, Database, dan Upload), template footer dimuat, lalu HTML dikirim kembali ke browser.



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

