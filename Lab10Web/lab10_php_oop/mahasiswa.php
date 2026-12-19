<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510051", "Gama Daya Laksana", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510052", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510053", "Siti Aminah", "Manajemen");

echo "<h3>Sebelum perubahan</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Hanya object pertama yang diubah
$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah mhs1 diubah</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>