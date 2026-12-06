<?php
$db = new Database();
$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);
$data = $db->getBarang($id);

if (!$data) {
    http_response_code(404);
    echo "<h2>Data tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . 'barang/index">Kembali</a></p>';
    return;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    foreach (["nama", "kategori", "harga_jual", "harga_beli", "stok"] as $kunci) {
        $data[$kunci] = (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? trim($_POST[$kunci]) : "";
    }

    if ($data["nama"] === "")
        $errors[] = "Nama barang wajib diisi.";
    if (!array_key_exists($data["kategori"], $daftarKategori))
        $errors[] = "Kategori tidak valid.";
    if (!is_numeric($data["harga_jual"]) || $data["harga_jual"] < 0)
        $errors[] = "Harga jual harus berupa angka.";
    if (!is_numeric($data["harga_beli"]) || $data["harga_beli"] < 0)
        $errors[] = "Harga beli harus berupa angka.";
    if (!ctype_digit($data["stok"]))
        $errors[] = "Stok harus berupa bilangan bulat.";

    if (!$errors) {
        $gambar = Upload::gambar($_FILES["file_gambar"] ?? []);   // null = pakai gambar lama

        if (
            $db->updateBarang(
                $id,
                $data["nama"],
                $data["kategori"],
                (float) $data["harga_jual"],
                (float) $data["harga_beli"],
                (int) $data["stok"],
                $gambar
            )
        ) {
            $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil diubah."];
            header("Location: " . BASE_URL . "barang/index");
            exit;
        }
        $errors[] = "Gagal mengubah data.";
    }
}

$form = new Form(BASE_URL . "barang/ubah?id=" . $id, "Simpan");
$form->addHidden("csrf", Form::token());
$form->addHidden("id", $id);
$form->addField("nama", "Nama Barang", "text", [], ["value" => $data["nama"], "required" => true]);
$form->addField("kategori", "Kategori", "select", $daftarKategori, ["value" => $data["kategori"]]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $data["harga_jual"], "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $data["harga_beli"], "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $data["stok"], "required" => true]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Ubah Barang</h2>
<?php foreach ($errors as $pesan): ?>
    <p class="error">
        <?= e($pesan) ?>
    </p>
<?php endforeach; ?>
<?php $form->displayForm(); ?>