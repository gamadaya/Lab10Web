<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang,
    <?= e($user["nama"]) ?>.
</p>

<table class="form">
    <tr>
        <td>Email</td>
        <td>:
            <?= e($user["email"]) ?>
        </td>
    </tr>
    <tr>
        <td>Role</td>
        <td>:
            <?= e($user["role"]) ?>
        </td>
    </tr>
</table>

<p>
    <a href="<?= BASE_URL ?>barang/index">Data Barang</a> |
    <a href="<?= BASE_URL ?>profil/index">Profil</a>
</p>

<form method="post" action="<?= BASE_URL ?>auth/logout">
    <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
    <button type="submit">Logout</button>
</form>