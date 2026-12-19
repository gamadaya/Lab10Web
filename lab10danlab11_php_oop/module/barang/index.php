<?php
$db = new Database();
$barang = $db->getAllBarang();
$login = Auth::check();
?>
<h2>Data Barang</h2>

<?php if ($login): ?>
    <p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>
<?php else: ?>
    <p><a href="<?= BASE_URL ?>auth/login">Login</a> untuk menambah, mengubah, atau menghapus data.</p>
<?php endif; ?>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <?php if ($login): ?>
            <th>Aksi</th><?php endif; ?>
    </tr>
    <?php foreach ($barang as $row): ?>
        <tr>
            <td>
                <?php if (!empty($row["gambar"])): ?>
                    <img src="<?= BASE_URL ?>assets/img/<?= e(basename($row["gambar"])) ?>" alt="<?= e($row["nama"]) ?>">
                <?php endif; ?>
            </td>
            <td><?= e($row["nama"]) ?></td>
            <td><?= e($row["kategori"]) ?></td>
            <td><?= e(formatRupiah($row["harga_beli"])) ?></td>
            <td><?= e(formatRupiah($row["harga_jual"])) ?></td>
            <td><?= e($row["stok"]) ?></td>
            <?php if ($login): ?>
                <td>
                    <a href="<?= BASE_URL ?>barang/ubah?id=<?= (int) $row["id_barang"] ?>">Ubah</a>
                    <form method="post" action="<?= BASE_URL ?>barang/hapus" style="display:inline"
                        onsubmit="return confirm('Hapus barang ini?');">
                        <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $row["id_barang"] ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (!$barang): ?>
        <tr>
            <td colspan="<?= $login ? 7 : 6 ?>">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>