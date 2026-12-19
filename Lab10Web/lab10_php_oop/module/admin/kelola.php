<?php
$db = new Database();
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
            <td>
                <?= (int) $u["id"] ?>
            </td>
            <td>
                <?= e($u["nama"]) ?>
            </td>
            <td>
                <?= e($u["email"]) ?>
            </td>
            <td>
                <?= e($u["role"]) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?>
        <tr>
            <td colspan="4">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>