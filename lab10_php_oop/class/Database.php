<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /** Hanya untuk SQL tetap tanpa input pengguna. */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Menjalankan prepared statement. Mengembalikan statement atau false. */
    private function run($sql, $types = "", $params = [])
    {
        try {
            $stmt = $this->conn->prepare($sql);
            if ($types !== "") {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        if ($stmt === false)
            return [];
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    /** Mengembalikan jumlah baris terpengaruh, atau false jika gagal. */
    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        if ($stmt === false)
            return false;
        $jumlah = $stmt->affected_rows;
        $stmt->close();
        return $jumlah;
    }

    /* ---------- Tabel users (Latihan 3) ---------- */
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute(
            "INSERT INTO users (nama, email) VALUES (?, ?)",
            "ss",
            [$nama, $email]
        ) !== false;
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]) > 0;
    }

    /* ---------- Tabel data_barang (aplikasi CRUD) ---------- */
    public function getAllBarang()
    {
        return $this->fetchAll("SELECT * FROM data_barang ORDER BY id_barang");
    }

    public function getBarang($id)
    {
        return $this->fetchOne("SELECT * FROM data_barang WHERE id_barang = ?", "i", [$id]);
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        return $this->execute(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)",
            "ssddis",
            [$nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar]
        ) !== false;
    }

    /** $gambar bernilai null = pertahankan gambar lama. */
    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        return $this->execute(
            "UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?,
             stok = ?, gambar = COALESCE(?, gambar) WHERE id_barang = ?",
            "ssddisi",
            [$nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id]
        ) !== false;
    }

    public function deleteBarang($id)
    {
        return $this->execute("DELETE FROM data_barang WHERE id_barang = ?", "i", [$id]) > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
    public function findUserByEmail($email)
    {
        return $this->fetchOne(
            "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1",
            "s",
            [$email]
        );
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";   // role selalu 'user', tidak bisa dipilih dari form
        return $this->execute(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
            "ssss",
            [$nama, $email, $passwordHash, $role]
        ) !== false;
    }
    public function getInsertId()
    {
        return $this->conn->insert_id;
    }
}
?>