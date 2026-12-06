<?php
class Upload
{
    /** Mengembalikan nama file tersimpan, atau null jika tidak ada/ gagal. */
    public static function gambar($file)
    {
        if (!is_array($file) || !isset($file["error"]) || $file["error"] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"], true)) {
            return null;
        }

        $nama = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', "_", basename($file["name"]));
        $tujuan = dirname(__DIR__) . "/assets/img/" . $nama;

        return move_uploaded_file($file["tmp_name"], $tujuan) ? $nama : null;
    }
}
?>