<?php 
$file_json = __DIR__ . '/data/buku.json';

/* =========================
   AMBIL SEMUA DATA BUKU
========================= */
function getDataBuku() {
    global $file_json; // mengambil variabel $file_json dari luar function

    if (!file_exists($file_json)) { // Jika file tidak ada, buat file baru dengan array kosong
        file_put_contents($file_json, json_encode([], JSON_PRETTY_PRINT)); // buat file baru dengan array kosong
    }

    $json = file_get_contents($file_json);
    $data = json_decode($json, true); // decode JSON menjadi array asosiatif

    if (!is_array($data)) { // Jika data bukan array, kembalikan array kosong
        $data = [];
    }

    return $data;
}

/* =========================
   SIMPAN SEMUA DATA KE JSON
========================= */
function saveDataBuku($data) {
    global $file_json; // mengambil variabel $file_json dari luar function
    file_put_contents($file_json, json_encode($data, JSON_PRETTY_PRINT)); // menyimpan data ke file JSON
}

/* =========================
   CARI BUKU BERDASARKAN KODE
========================= */
function cariBukuByKode($kode) {
    $data = getDataBuku();

    foreach ($data as $buku) {
        if (isset($buku['kode_buku']) && $buku['kode_buku'] == $kode) {
            return $buku;
        }
    }

    return null;
}

/* =========================
   TAMBAH DATA BUKU
========================= */
function tambahBuku($bukuBaru) {
    $data = getDataBuku(); // Ambil data buku yang sudah ada

    // Cegah duplikat kode_buku
    if (cariBukuByKode($bukuBaru['kode_buku'])) {
        return false;
    }

    $data[] = $bukuBaru; // Tambahkan buku baru ke array data
    saveDataBuku($data);
    return true;
}

/* =========================
   UPDATE DATA BUKU
========================= */
function updateBuku($kode, $dataBaru) {
    $data = getDataBuku();

    foreach ($data as $i => $buku) {
        if (isset($buku['kode_buku']) && $buku['kode_buku'] == $kode) { // Temukan buku dengan kode yang sesuai
            $data[$i] = $dataBaru; // Update data buku yang ditemukan
            saveDataBuku($data); // Simpan perubahan ke file JSON
            return true;
        }
    }

    return false;
}
/* =========================
   HAPUS DATA BUKU
========================= */
function hapusBuku($kode) {
    $data = getDataBuku();

    foreach ($data as $i => $buku) {
        if (isset($buku['kode_buku']) && $buku['kode_buku'] == $kode) { // Temukan buku dengan kode yang sesuai
            unset($data[$i]);
            saveDataBuku(array_values($data)); // Simpan perubahan ke file JSON
            return true;
        }
    }

    return false;
}
?>