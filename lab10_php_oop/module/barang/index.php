<?php
$db = new Database();
$barang = $db->getAllBarang();
?>
<h2>Data Barang</h2>
<p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($barang as $row): ?>
        <tr>
            <td>
                <?php if (!empty($row["gambar"])): ?>
                    <img src="<?= BASE_URL ?>assets/img/<?= e(basename($row["gambar"])) ?>" alt="
            <?= e($row["nama"]) ?>">
                <?php endif; ?>
            </td>
            <td>
                <?= e($row["nama"]) ?>
            </td>
            <td>
                <?= e($row["kategori"]) ?>
            </td>
            <td>
                <?= e(formatRupiah($row["harga_beli"])) ?>
            </td>
            <td>
                <?= e(formatRupiah($row["harga_jual"])) ?>
            </td>
            <td>
                <?= e($row["stok"]) ?>
            </td>
            <td>
                <a href="<?= BASE_URL ?>barang/ubah?id=<?= (int) $row["id_barang"] ?>">Ubah</a>
                <form method="post" action="<?= BASE_URL ?>barang/hapus" style="display:inline"
                    onsubmit="return confirm('Hapus barang ini?');">
                    <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $row["id_barang"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$barang): ?>
        <tr>
            <td colspan="7">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>