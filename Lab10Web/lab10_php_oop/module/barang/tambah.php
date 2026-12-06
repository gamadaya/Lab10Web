<?php
$errors = [];
$input = ["nama" => "", "kategori" => "Komputer", "harga_jual" => "", "harga_beli" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Form::verify();

    foreach ($input as $kunci => $default) {
        $input[$kunci] = (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? trim($_POST[$kunci]) : "";
    }

    if ($input["nama"] === "")
        $errors[] = "Nama barang wajib diisi.";
    if (!array_key_exists($input["kategori"], $daftarKategori))
        $errors[] = "Kategori tidak valid.";
    if (!is_numeric($input["harga_jual"]) || $input["harga_jual"] < 0)
        $errors[] = "Harga jual harus berupa angka.";
    if (!is_numeric($input["harga_beli"]) || $input["harga_beli"] < 0)
        $errors[] = "Harga beli harus berupa angka.";
    if (!ctype_digit($input["stok"]))
        $errors[] = "Stok harus berupa bilangan bulat.";

    if (!$errors) {
        $gambar = Upload::gambar($_FILES["file_gambar"] ?? []);
        $db = new Database();

        if (
            $db->insertBarang(
                $input["nama"],
                $input["kategori"],
                (float) $input["harga_jual"],
                (float) $input["harga_beli"],
                (int) $input["stok"],
                $gambar
            )
        ) {
            $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Barang berhasil ditambahkan."];
            header("Location: " . BASE_URL . "barang/index");
            exit;
        }
        $errors[] = "Gagal menyimpan data.";
    }
}

$form = new Form(BASE_URL . "barang/tambah", "Simpan");
$form->addHidden("csrf", Form::token());
$form->addField("nama", "Nama Barang", "text", [], ["value" => $input["nama"], "required" => true]);
$form->addField("kategori", "Kategori", "select", $daftarKategori, ["value" => $input["kategori"]]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $input["harga_jual"], "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $input["harga_beli"], "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $input["stok"], "required" => true]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Tambah Barang</h2>
<?php foreach ($errors as $pesan): ?>
    <p class="error"><?= e($pesan) ?></p>
<?php endforeach; ?>
<?php $form->displayForm(); ?>