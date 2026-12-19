<?php
if (Auth::check()) {
    header("Location: " . BASE_URL . "dashboard/index");
    exit;
}

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    $email = ambilPost("email");
    $password = ambilPost("password", false);

    $db = new Database();
    $user = $db->findUserByEmail($email);

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = [
            "id" => (int) $user["id"],
            "nama" => $user["nama"],
            "email" => $user["email"],
            "role" => $user["role"]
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