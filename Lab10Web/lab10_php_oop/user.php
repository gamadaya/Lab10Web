<?php
session_start();
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        Form::verify();

        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int) $_POST["hapus_id"])
                ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama = trim(is_string($_POST["nama"] ?? null) ? $_POST["nama"] : "");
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

<head>
    <meta charset="UTF-8">
    <title>Data User (OOP)</title>
</head>

<body>
    <h2>Form Input User (OOP)</h2>
    <p>
        <?= e($pesan) ?>
    </p>
    <?php $form->displayForm(); ?>

    <h2>Daftar User</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td>
                    <?= e($u["id"]) ?>
                </td>
                <td>
                    <?= e($u["nama"]) ?>
                </td>
                <td>
                    <?= e($u["email"]) ?>
                </td>
                <td>
                    <form method="post" onsubmit="return confirm('Hapus user ini?');">
                        <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                        <input type="hidden" name="hapus_id" value="<?= (int) $u["id"] ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$users): ?>
            <tr>
                <td colspan="4">Belum ada data</td>
            </tr>
        <?php endif; ?>
    </table>
</body>

</html>