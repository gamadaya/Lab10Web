(function () {
  "use strict";

  const app = document.getElementById("app-barang");
  if (!app) return;

  const API = app.dataset.api;
  const BASE = app.dataset.base;
  const CSRF = app.dataset.csrf;
  const LOGIN = app.dataset.login === "1";

  const daftar = document.getElementById("daftar-barang");
  const form = document.getElementById("form-barang");
  const pesan = document.getElementById("pesan-api");
  const tombolSimpan = document.getElementById("tombol-simpan");
  const tombolBatal = document.getElementById("tombol-batal");

  let idDiubah = null; // null = mode tambah (POST), angka = mode ubah (PUT)

  function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
  }

  // Pembungkus fetch: memeriksa response.ok dan mengambil pesan error dari JSON
  async function kirim(method, url, body) {
    const opsi = { method: method, headers: { Accept: "application/json" } };
    if (body !== undefined) {
      opsi.headers["Content-Type"] = "application/json";
      opsi.body = JSON.stringify(body);
    }
    if (method !== "GET") {
      opsi.headers["X-CSRF-Token"] = CSRF;
    }

    const response = await fetch(url, opsi);

    let hasil = {};
    try {
      hasil = await response.json();
    } catch (e) {
      // Respons bukan JSON; hasil dibiarkan kosong
    }

    if (!response.ok) {
      let teks = hasil.message || "HTTP " + response.status;
      if (Array.isArray(hasil.errors)) {
        teks += ": " + hasil.errors.join(" ");
      }
      throw new Error(teks);
    }
    return hasil;
  }

  function tombol(label, aksi) {
    const el = document.createElement("button");
    el.type = "button";
    el.textContent = label;
    el.addEventListener("click", aksi);
    return el;
  }

  function buatTabel(data) {
    const tabel = document.createElement("table");
    const kepala = tabel.createTHead().insertRow();
    const kolom = [
      "Gambar",
      "Nama Barang",
      "Kategori",
      "Harga Beli",
      "Harga Jual",
      "Stok",
    ];
    if (LOGIN) kolom.push("Aksi");

    kolom.forEach(function (teks) {
      const th = document.createElement("th");
      th.textContent = teks;
      kepala.appendChild(th);
    });

    const badan = tabel.createTBody();
    data.forEach(function (barang) {
      const baris = badan.insertRow();

      const sel = baris.insertCell();
      if (barang.gambar) {
        const img = document.createElement("img");
        const berkas = String(barang.gambar).split("/").pop();
        img.src = BASE + "assets/img/" + encodeURIComponent(berkas);
        img.alt = barang.nama;
        sel.appendChild(img);
      }

      baris.insertCell().textContent = barang.nama;
      baris.insertCell().textContent = barang.kategori;
      baris.insertCell().textContent = formatRupiah(barang.harga_beli);
      baris.insertCell().textContent = formatRupiah(barang.harga_jual);
      baris.insertCell().textContent = barang.stok;

      if (LOGIN) {
        baris.insertCell().append(
          tombol("Ubah", function () {
            mulaiUbah(barang);
          }),
          " ",
          tombol("Hapus", function () {
            hapusBarang(barang);
          }),
        );
      }
    });

    return tabel;
  }

  async function loadBarang() {
    daftar.textContent = "Memuat data...";
    try {
      const hasil = await kirim("GET", API);
      if (!hasil.success) {
        throw new Error(hasil.message || "Gagal mengambil data");
      }
      if (hasil.data.length === 0) {
        daftar.textContent = "Belum ada barang.";
        return;
      }
      daftar.replaceChildren(buatTabel(hasil.data));
    } catch (error) {
      daftar.textContent = "Gagal memuat data: " + error.message;
      console.error(error);
    }
  }

  function mulaiUbah(barang) {
    idDiubah = barang.id_barang;
    form.elements["nama"].value = barang.nama;
    form.elements["kategori"].value = barang.kategori;
    form.elements["harga_jual"].value = barang.harga_jual;
    form.elements["harga_beli"].value = barang.harga_beli;
    form.elements["stok"].value = barang.stok;
    tombolSimpan.textContent = "Perbarui Barang";
    tombolBatal.hidden = false;
    pesan.textContent = "Mengubah barang: " + barang.nama;
    form.scrollIntoView({ behavior: "smooth" });
  }

  function batalUbah() {
    idDiubah = null;
    form.reset();
    tombolSimpan.textContent = "Simpan Barang";
    tombolBatal.hidden = true;
  }

  async function hapusBarang(barang) {
    if (!confirm('Hapus barang "' + barang.nama + '"?')) return;

    pesan.textContent = "Menghapus data...";
    try {
      const hasil = await kirim(
        "DELETE",
        API + "?id=" + encodeURIComponent(barang.id_barang),
      );
      pesan.textContent = hasil.message;
      if (idDiubah === barang.id_barang) batalUbah();
      await loadBarang();
    } catch (error) {
      pesan.textContent = "Gagal: " + error.message;
    }
  }

  form.addEventListener("submit", async function (event) {
    event.preventDefault();

    const payload = {
      nama: form.elements["nama"].value.trim(),
      kategori: form.elements["kategori"].value,
      harga_jual: form.elements["harga_jual"].value.trim(),
      harga_beli: form.elements["harga_beli"].value.trim(),
      stok: form.elements["stok"].value.trim(),
    };

    const method = idDiubah === null ? "POST" : "PUT";
    const url =
      idDiubah === null ? API : API + "?id=" + encodeURIComponent(idDiubah);

    pesan.textContent = "Mengirim data...";
    try {
      const hasil = await kirim(method, url, payload);
      pesan.textContent = hasil.message;
      batalUbah();
      await loadBarang();
    } catch (error) {
      pesan.textContent = "Gagal: " + error.message;
    }
  });

  tombolBatal.addEventListener("click", function () {
    batalUbah();
    pesan.textContent = "";
  });

  document.addEventListener("DOMContentLoaded", loadBarang);
})();
