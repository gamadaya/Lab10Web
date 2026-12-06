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
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

function formatRupiah($angka)
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}

$daftarKategori = [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
];

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routes = [
    "barang/index" => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php"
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