<?php
session_start();

//Data username dan password yang benar
$username_admin = "Ardika";
$password_admin = "12345";

// Fungsi untuk memeriksa login input user dengan data login yang benar
function cekLogin($username, $password, $userBenar, $passBenar) {
    return ($username === $userBenar && $password === $passBenar);
}

// Fungsi untuk Mengecek apakah waktu tunggu sudah habis
function waktuTungguHabis() {
    return time() > $_SESSION['lock_time'];
}

// Cek apakah ada kesalahan login sebelumnya
if (!isset($_SESSION['gagal'])) {
    $_SESSION['gagal'] = 0;
}

// Pesan jika Gagal login
$pesan = "";

// Sintak jika form login disubmit
if (isset($_POST['login'])) {

    // Cek apakah login sedang dikunci
    if (isset($_SESSION['lock_time']) && !waktuTungguHabis()) {
        $sisa = $_SESSION['lock_time'] - time();
        $pesan = "<div class='alert alert-danger'>
                    Login dikunci! Coba lagi dalam <b><span id='countdown'>$sisa</span> detik</b>.
                  </div>

                  <script>
                    let waktu = $sisa; // Ambil sisa waktu dari PHP

                    let timer = setInterval(function(){
                        waktu--;
                        document.getElementById('countdown').innerText = waktu;

                        if(waktu <= 0){
                            clearInterval(timer);
                            location.reload(); // reload halaman
                        }
                    },1000);
                  </script>";
    } else {
        // Reset login jika waktu blok sudah habis
        unset($_SESSION['lock_time']);

        // Ambil data dari input user di form login
        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';

        // Cek apakah login benar
        if (cekLogin($user, $pass, $username_admin, $password_admin)) {
          // Cek Agar Login sesuai
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user;
            $_SESSION['gagal'] = 0;

            // Berhasil login, arahkan ke halaman dashboard/home (MENGGUNAN JAVASCRIPT ALERT)
            echo "<script>
                alert('Login Berhasil!, selamat datang $user.');
                window.location.href = 'home.php';
             </script>";

            // header("Location: home.php");
            exit();

        } else {
            // Jika Login salah, Tambahkan jumlah kegagalan Login
            $_SESSION['gagal']++;

            // Jika salah sama dengan 3/lebih, kunci login selama 30 detik
            if ($_SESSION['gagal'] >= 3) {
                $_SESSION['lock_time'] = time() + 30; // Kunci login selama 30 detik
                $_SESSION['gagal'] = 0; // Reset jumlah kegagalan login

                // Pesan jika login akan dikunci
                $pesan = "<div class='alert alert-danger'>
                            Anda salah memasukan username atau password sebanyak 3 kali. Login dikunci 30 detik!
                          </div>";
            } else {
              // Pesan Jika Login salah
                $pesan = "<div class='alert alert-warning'>
                            Username atau Password yang anda ketikkan salah!
                          </div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Login</title>
  <!-- FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="asset/login.css">
</head>

<body>
  <div class="login text-center">
    <div class="position-relative top-0 start-0 text-white mb-5">
      <h1 class="display-4 fw-semibold">Selamat Datang!</h1>
      <h3>Di Sistem UKK RPL 2026</h3>
    </div>

    <div class="login-box">
      <div class="my-4">
        <img src="asset/img/oneska.png" style="height:120px;" alt="">
        <h2 class="text-dark fw-bold">LOGIN</h2>
        <small class="text-dark">Silakan Login untuk melanjutkan</small>
      </div>

      <!-- Menampilkan pesan error -->
      <?= $pesan ?>

      <form method="POST">
        <div class="form-floating">
          <input type="text" class="form-control" name="username" id="username" placeholder="Username" required><br>
          <label class="form-label bi bi-person" for="username"> Username</label>
        </div>
        <div class="form-floating">
          <input type="password" class="form-control" name="password" id="password" placeholder="Password" required><br>
          <label class="form-label bi bi-key" for="password"> Password</label>
          <small class="d-flex justify-content-end mb-2">
            <a href="#" class="text-decoration-none text-muted">Lupa Password??</a>
          </small>
        </div>
        <button type="submit" name="login" class="btn btn-primary mb-2 w-100 fw-bold">Login</button>
        <button type="reset" class="btn btn-outline-secondary w-100 fw-bold">Batal</button>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
  </script>
</body>

</html>