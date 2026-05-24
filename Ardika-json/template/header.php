<?php
// Kode untuk memastikan bahwa session hanya akan dimulai jika belum ada session yang aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// mencegah caching, jika user sudah logout maka harus login kembali
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Pengecekan jika user belum login maka akan di lempar ke halaman Login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;   
}

?>

<!-- proteksi JavaScript BFCache (mengatasi gagal logout di chrome dan edge)-->
<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

<!DOCTYPE html>
<html lang="en">
<head>
        <title>UK RPL 2026</title>
        <!-- FONT -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- css -->
         <link rel="stylesheet" href="asset/style.css">
        <link rel="stylesheet" href="asset/bootstrap/bootstrap.min.css"> <!-- Opsional -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
<body>

    <div class="header">  
        <h2>APLIKASI SISTEM UK RPL</h2>
    </div>   
    