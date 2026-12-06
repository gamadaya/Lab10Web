<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Penghapusan hanya dapat dilakukan lewat tombol Hapus."];
    header("Location: " . BASE_URL . "barang/index");
    exit;
}

Form::verify();

$db = new Database();
if ($db->deleteBarang((int) ($_POST["id"] ?? 0))) {
    $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil dihapus."];
} else {
    $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Barang tidak ditemukan atau gagal dihapus."];
}

header("Location: " . BASE_URL . "barang/index");
exit;