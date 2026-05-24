<?php 
    include 'template/header.php';    
    include 'sidebar.php';

    // Inisialisasi variabel untuk hasil
    $hasilAsc = "";
    $hasilDesc = "";

// Proses ketika form disubmit
if(isset($_POST['proses'])){
    // Mengambil Angka yang diinputkan user
    $input = $_POST['angka'];

    // Ubah string jadi array
    $arrayAngka = explode(",", $input);

    // Hapus spasi kiri kanan pada setiap elemen array
    $arrayAngka = array_map('trim', $arrayAngka);

    // Sorting Ascending (ubah dari angka kecil ke besar)
    $asc = $arrayAngka;
    sort($asc);

    // Sorting Descending (ubah dari angka besar ke kecil)
    $desc = $arrayAngka;
    rsort($desc);

    // Ubah lagi array menjadi string untuk ditampilkan
    $hasilAsc = implode(", ", $asc);
    $hasilDesc = implode(", ", $desc);
}
?>

<div class="d-flex flex-column h-100">
    <div class="m-t">
        <div class="mx-auto p-5 rounded-2 shadow mt-5 bg-body-tertiary" style="width: 550px;">
            <h2 class="text-center fw-bold">Pengolahan Angka Array</h2>
            <form method="POST">
                <div class="modal-body">
                    <small for="angka" class="label-control text-muted">Masukkan Deretan Angka dengan pemisah koma (,)</small>
                    <input type="text" name="angka" class="form-control" placeholder="Contoh: 8,2,10,1,5" required><br>
                    <div class="d-flex gap-2">
                        <button name="proses" class="btn btn-success w-50">Proses</button>
                        <button type="reset" class="btn btn-secondary w-50">Reset</button>
                    </div>
                </div>
            </form>

            <?php if($hasilAsc != ""){ ?>
            <hr>
            <p><b>Input User:</b> <?= $input ?></p>
            <p><b>Ascending:</b> <?= $hasilAsc ?></p>
            <p><b>Descending:</b> <?= $hasilDesc ?></p>
            <?php } ?>
        </div>
    </div>
    <?php include 'template/footer.php'; ?>
</div>