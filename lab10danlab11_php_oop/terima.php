<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

function ambil($kunci)
{
    $nilai = $_POST[$kunci] ?? "";
    return is_string($nilai) ? trim($nilai) : "";
}

$hobi = (isset($_POST["hobi"]) && is_array($_POST["hobi"])) ? $_POST["hobi"] : [];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Diterima</title>
</head>

<body>
    <h2>Data yang Diterima</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td>Nama</td>
            <td>
                <?= e(ambil("nama")) ?>
            </td>
        </tr>
        <tr>
            <td>Email</td>
            <td>
                <?= e(ambil("email")) ?>
            </td>
        </tr>
        <tr>
            <td>Password</td>
            <td>(tidak ditampilkan)</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>
                <?= e(ambil("tgl_lahir")) ?>
            </td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>
                <?= e(ambil("jenis_kelamin")) ?>
            </td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>
                <?= e(ambil("agama")) ?>
            </td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td>
                <?= e(implode(", ", array_map("strval", $hobi))) ?>
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>
                <?= nl2br(e(ambil("alamat"))) ?>
            </td>
        </tr>
    </table>
    <p><a href="form_input.php">Kembali</a></p>
</body>

</html>