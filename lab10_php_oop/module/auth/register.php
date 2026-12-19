<?php
if (Auth::check()) {
    header("Location: " . BASE_URL . "dashboard/index");
    exit;
}

$pesan = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    $nama = ambilPost("nama");
    $email = ambilPost("email");
    $password = ambilPost("password", false);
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
    <p class="error">
        <?= e($pesan) ?>
    </p>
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