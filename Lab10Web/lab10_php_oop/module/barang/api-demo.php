<form id="form-barang" class="form-api">
    <fieldset>
        <legend>Form Barang</legend>

        <div class="baris">
            <label for="f-nama">Nama Barang</label>
            <input type="text" id="f-nama" name="nama" maxlength="50" placeholder="Contoh: Laptop Asus" required>
        </div>

        <div class="baris">
            <label for="f-kategori">Kategori</label>
            <select id="f-kategori" name="kategori">
                <?php foreach ($daftarKategori as $kat): ?>
                    <option value="<?= e($kat) ?>">
                        <?= e($kat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="baris">
            <label for="f-harga-jual">Harga Jual (Rp)</label>
            <input type="number" id="f-harga-jual" name="harga_jual" min="0" placeholder="Contoh: 8500000" required>
        </div>

        <div class="baris">
            <label for="f-harga-beli">Harga Beli (Rp)</label>
            <input type="number" id="f-harga-beli" name="harga_beli" min="0" placeholder="Contoh: 7500000" required>
        </div>

        <div class="baris">
            <label for="f-stok">Stok</label>
            <input type="number" id="f-stok" name="stok" min="0" placeholder="Contoh: 10" required>
        </div>

        <div class="aksi-form">
            <button type="submit" id="tombol-simpan">Simpan Barang</button>
            <button type="button" id="tombol-batal" hidden>Batal</button>
        </div>
    </fieldset>
</form>
<p id="pesan-api" aria-live="polite"></p>
</div>

<script src="<?= BASE_URL ?>assets/js/barang-api.js" defer></script>