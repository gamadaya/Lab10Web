<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table class="form">
    <tr>
        <td>Nama</td>
        <td>:
            <?= e($user["nama"]) ?>
        </td>
    </tr>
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
<p><a href="<?= BASE_URL ?>dashboard/index">Kembali ke dashboard</a></p>