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

    $nama = (isset($input['nama']) && is_string($input['nama'])) ? trim($input['nama']) : '';
    $kategori = (isset($input['kategori']) && is_string($input['kategori'])) ? trim($input['kategori']) : '';
    $hargaJual = $input['harga_jual'] ?? null;
    $hargaBeli = $input['harga_beli'] ?? null;
    $stok = $input['stok'] ?? null;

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
    if (
        is_bool($stok) || filter_var(
            $stok,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 2147483647]]
        ) === false
    ) {
        $errors[] = 'Stok harus berupa bilangan bulat (0 atau lebih).';
    }

    return [
        $errors,
        [
            'nama' => $nama,
            'kategori' => $kategori,
            'harga_jual' => (float) $hargaJual,
            'harga_beli' => (float) $hargaBeli,
            'stok' => (int) $stok
        ]
    ];
}

function formatBarang($row)
{
    return [
        'id_barang' => (int) $row['id_barang'],
        'nama' => $row['nama'],
        'kategori' => $row['kategori'],
        'gambar' => $row['gambar'],
        'harga_beli' => (float) $row['harga_beli'],
        'harga_jual' => (float) $row['harga_jual'],
        'stok' => (int) $row['stok']
    ];
}

$method = $_SERVER['REQUEST_METHOD'];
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
            if (
                $db->insertBarang(
                    $data['nama'],
                    $data['kategori'],
                    $data['harga_jual'],
                    $data['harga_beli'],
                    $data['stok'],
                    null
                )
            ) {
                kirimJson(201, [
                    'success' => true,
                    'message' => 'Barang berhasil ditambahkan',
                    'id' => $db->getInsertId()
                ]);
            }
            pesanError(500, 'Gagal menyimpan barang');
            break;

        case 'PUT':
        case 'PATCH':
            $id = ambilId();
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
            if (
                $db->updateBarang(
                    $id,
                    $data['nama'],
                    $data['kategori'],
                    $data['harga_jual'],
                    $data['harga_beli'],
                    $data['stok'],
                    null
                )
            ) {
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