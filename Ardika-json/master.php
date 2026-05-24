<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$notif = "";

require "json_helper.php";

/* ======================
   HAPUS
====================== */
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];

    $buku = cariBukuByKode($kode);
    if ($buku) {
        hapusBuku($kode);
        $notif = "<div class='alert alert-success d-flex justify-content-between' role='alert'>Data buku berhasil dihapus!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $notif = "<div class='alert alert-danger d-flex justify-content-between' role='alert'>Data buku tidak ditemukan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

/* ======================
   TAMBAH
====================== */
if (isset($_POST['tambah'])) {
    $kode_buku = trim($_POST['kode_buku']);
    $nama_buku = trim($_POST['nama_buku']);
    $kategori = trim($_POST['kategori']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);

    // Validasi kode buku duplikat
    if (cariBukuByKode($kode_buku)) {
        $notif = "<div class='alert alert-danger d-flex justify-content-between' role='alert'>Gagal! Kode buku sudah digunakan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $bukuBaru = [
            "kode_buku" => $kode_buku,
            "nama_buku" => $nama_buku,
            "kategori" => $kategori,
            "penerbit" => $penerbit,
            "tahun_terbit" => $tahun_terbit
        ];

        tambahBuku($bukuBaru);
        $notif = "<div class='alert alert-success d-flex justify-content-between' role='alert'>Data buku berhasil ditambahkan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

/* ======================
   UPDATE
====================== */
if (isset($_POST['update'])) {
    $kode_buku = trim($_POST['kode_buku']);
    $nama_buku = trim($_POST['nama_buku']);
    $kategori = trim($_POST['kategori']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);

    $dataBaru = [
        "kode_buku" => $kode_buku,
        "nama_buku" => $nama_buku,
        "kategori" => $kategori,
        "penerbit" => $penerbit,
        "tahun_terbit" => $tahun_terbit
    ];

    $berhasil = updateBuku($kode_buku, $dataBaru);

    if ($berhasil) {
        $notif = "<div class='alert alert-success d-flex justify-content-between' role='alert'>Data buku berhasil diupdate!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $notif = "<div class='alert alert-danger d-flex justify-content-between' role='alert'>Gagal update! Data buku tidak ditemukan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

/* ======================
   AMBIL DATA BUKU
====================== */
$dataBuku = getDataBuku();

/* ======================
   SEARCH & SORT
====================== */
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "kode_asc";

/* ======================
   FILTER PENCARIAN
====================== */
if ($keyword != "") {
    $dataBuku = array_filter($dataBuku, function ($buku) use ($keyword) {
        return
            stripos($buku['kode_buku'], $keyword) !== false ||
            stripos($buku['nama_buku'], $keyword) !== false ||
            stripos($buku['kategori'], $keyword) !== false ||
            stripos($buku['penerbit'], $keyword) !== false;
    });

    // reset index array setelah filter
    $dataBuku = array_values($dataBuku);
}

/* ======================
   SORTING DINAMIS
====================== */
switch ($sort) {
    case "kode_desc":
        usort($dataBuku, function ($a, $b) {
            return strcmp($b['kode_buku'], $a['kode_buku']);
        });
        break;

    case "nama_asc":
        usort($dataBuku, function ($a, $b) {
            return strcmp($a['nama_buku'], $b['nama_buku']);
        });
        break;

    case "tahun_desc":
        usort($dataBuku, function ($a, $b) {
            return ($b['tahun_terbit'] ?? 0) <=> ($a['tahun_terbit'] ?? 0);
        });
        break;

    case "tahun_asc":
        usort($dataBuku, function ($a, $b) {
            return ($a['tahun_terbit'] ?? 0) <=> ($b['tahun_terbit'] ?? 0);
        });
        break;

    case "kode_asc":
    default:
        usort($dataBuku, function ($a, $b) {
            return strcmp($a['kode_buku'], $b['kode_buku']);
        });
        break;
}
?>

<?php include "template/header.php"; ?>
<?php include "sidebar.php"; ?>

<main class="m-l m-t p-5">
    <div class="container-fluid">
        <!-- Tombol Tambah -->
        <button class="btn btn-success mb-3 fw-semibold bi bi-plus-circle" data-bs-toggle="modal"
            data-bs-target="#modalTambah">
            Tambah Data
        </button>

        <!-- Form Search + Sorting -->
        <div class="p-5 mb-5 shadow bg-body-tertiary rounded-2 d-flex flex-column justify-content-center">
            <form method="GET" class="row g-3 mb-4 align-items-end">
                <div class="col-md-5">
                    <h2 class="form-label fw-semibold">Cari Buku</h2>
                    <input type="text" name="keyword" class="form-control"
                        placeholder="Cari kode, nama, kategori, atau penerbit..."
                        value="<?= htmlspecialchars($keyword) ?>">
                </div>
        
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Urutkan Data</label>
                    <select name="sort" class="form-select">
                        <option value="kode_asc" <?= $sort == "kode_asc" ? "selected" : "" ?>>Kode Buku ASC</option>
                        <option value="kode_desc" <?= $sort == "kode_desc" ? "selected" : "" ?>>Kode Buku DESC</option>
                        <option value="nama_asc" <?= $sort == "nama_asc" ? "selected" : "" ?>>Nama Buku A-Z</option>
                        <option value="tahun_desc" <?= $sort == "tahun_desc" ? "selected" : "" ?>>Tahun Terbit Terbaru</option>
                        <option value="tahun_asc" <?= $sort == "tahun_asc" ? "selected" : "" ?>>Tahun Terbit Terlama</option>
                    </select>
                </div>
        
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 bi bi-search"> Cari</button>
                    <a href="master.php" class="btn btn-secondary w-100 bi bi-arrow-clockwise"> Reset</a>
                </div>
            </form>
        </div>

        <div class="p-5 shadow bg-body-tertiary rounded-2 d-flex flex-column justify-content-center">
            <h2 class="mb-4">Master Data Buku</h2>

            <?php if ($notif != "") : ?>
            <?= $notif ?>
            <?php endif; ?>


            <!-- Tabel Data Buku -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Nama Buku</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($dataBuku) > 0) : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($dataBuku as $row) : ?>

                            <?php
                                $badge = "text-bg-secondary"; // warna default

                                    if ($row['kategori'] == "Novel") {
                                        $badge = "bg-primary-subtle text-primary";
                                    } elseif ($row['kategori'] == "Pendidikan") {
                                        $badge = "bg-success-subtle text-success";
                                    } elseif ($row['kategori'] == "Produktif") {
                                        $badge = "bg-dark-subtle text-dark";
                                    } elseif ($row['kategori'] == "Sejarah") {
                                        $badge = "bg-warning-subtle text-warning";
                                    } elseif ($row['kategori'] == "Komik") {
                                        $badge = "bg-danger-subtle text-danger";
                                    }
                            ?>
                            

                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['kode_buku']) ?></td>
                            <td><?= htmlspecialchars($row['nama_buku']) ?></td>
                            <td>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($row['kategori']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($row['penerbit']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['tahun_terbit']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-warning px-3" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit<?= $row['kode_buku'] ?>">
                                    Edit
                                </button>
                                <button class="btn btn-sm btn-danger px-2 py-2" data-bs-toggle="modal"
                                    data-bs-target="#hapus<?= $row['kode_buku'] ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                    </tbody>

                    <?php foreach ($dataBuku as $row) : ?>
                        <!-- Modal Edit -->
                        <div class="modal fade" id="modalEdit<?= $row['kode_buku'] ?>" data-bs-backdrop="static"
                            data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header edit-header">
                                        <h5 class="modal-title">Edit Data Buku</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    
                                    <form method="POST">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Buku</label>
                                                <input type="text" readonly name="kode_buku" class="form-control"
                                                    value="<?= htmlspecialchars($row['kode_buku']) ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Nama Buku</label>
                                                <input type="text" name="nama_buku" class="form-control"
                                                    value="<?= htmlspecialchars($row['nama_buku']) ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kategori</label>
                                                <select name="kategori" class="form-control form-select">
                                                    <option value="Novel"
                                                        <?= htmlspecialchars($row['kategori'])=="Novel" ? "selected" : "" ?>>Novel
                                                    </option>

                                                    <option value="Pendidikan"
                                                        <?= htmlspecialchars($row['kategori'])=="Pendidikan" ? "selected" : "" ?>>Pendidikan
                                                    </option>

                                                    <option value="Produktif"
                                                        <?= htmlspecialchars($row['kategori'])=="Produktif" ? "selected" : "" ?>>Produktif
                                                    </option>

                                                    <option value="Sejarah"
                                                        <?= htmlspecialchars($row['kategori'])=="Sejarah" ? "selected" : "" ?>>Sejarah
                                                    </option>

                                                    <option value="Komik"
                                                        <?= htmlspecialchars($row['kategori'])=="Komik" ? "selected" : "" ?>>Komik
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Penerbit</label>
                                                <input type="text" name="penerbit" class="form-control"
                                                    value="<?= htmlspecialchars($row['penerbit']) ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Tahun Terbit</label>
                                                <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2099"
                                                    value="<?= htmlspecialchars($row['tahun_terbit']) ?>" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" name="update" class="btn btn-warning">Update</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                            aria-labelledby="staticBackdropLabel" aria-hidden="true" id="hapus<?= $row['kode_buku'] ?>">
                            <div class="modal-dialog  modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header delete-header">
                                        <h5>Hapus Buku</h5>
                                    </div>

                                    <div class="modal-body text-center">
                                        <p>Yakin ingin menghapus buku <b><?= $row['kode_buku'] ?></b>?</p>
                                        <b><?= $row['nama_buku'] ?></b>
                                    </div>

                                    <div class="modal-footer">
                                        <a href="master.php?hapus=<?= $row['kode_buku'] ?>" class="btn btn-danger">Hapus</a>
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                                            Batal
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data buku.</td>
                        </tr>
                        <?php endif; ?>
                </table>
            </div>

            <!-- Modal Tambah -->
            <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Buku</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Kode Buku</label>
                                    <input type="text" name="kode_buku" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Buku</label>
                                    <input type="text" name="nama_buku" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select name="kategori" class="form-control form-select" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Novel">Novel</option>
                                        <option value="Pendidikan">Pendidikan</option>
                                        <option value="Produktif">Produktif</option>
                                        <option value="Sejarah">Sejarah</option>
                                        <option value="Komik">Komik</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tahun Terbit</label>
                                    <input type="number" name="tahun_terbit" class="form-control" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "template/footer.php"; ?>