<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit; //hentikan script supaya sisa halaman login tidak ikut dikirim
}

//pesan kalau login gagal, diisi di bawah dan ditampilkan di bawah form
$pesanGagal = "";

//check apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //ambil data dari form, ?? "" supaya tidak muncul warning kalau datanya tidak ada
    $userInput = $_POST['user'] ?? "";
    $passInput = $_POST['pass'] ?? "";

    $username = $userInput;
    $password = md5($passInput); //md5 supaya sama dengan password yang tersimpan di database

    //prepared statement
    $stmt = $conn->prepare("SELECT *
                            FROM user
                            WHERE username=? AND password=?");

    //parameter binding
    $stmt->bind_param("ss", $username, $password); //username string dan password string

    //database executes the statement
    $stmt->execute();

    //menampung hasil eksekusi
    $hasil = $stmt->get_result();

    //mengambil baris dari hasil sebagai array asosiatif
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    //check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        //jika data ada (berhasil), simpan username ke session lalu alihkan ke halaman admin
        $_SESSION['username'] = $row['username'];
        header("location:admin.php");
        exit;
    } else {
        //jika data tidak ada (gagal), tetap di halaman login dan tampilkan pesan
        $pesanGagal = "Username dan Password Salah";
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Catatan Ngoding</title>
    <script>
      // ikut tema yang dipilih di halaman utama (Dark/Light dari tugas JavaScript)
      try {
        if (localStorage.getItem("tema-journal") === "gelap") document.documentElement.classList.add("tema-gelap");
      } catch (e) {}
    </script>
    <link rel="icon" href="img/logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@500;700&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      /* warna disamakan dengan index.php (tema buku catatan) */
      :root {
        --paper: #f7f2e8;
        --card: #fffdf8;
        --ink: #1c1917;
        --ink-soft: #57534e;
        --tomato: #ff5b3a;
        --mustard: #f5b82e;
        --bs-body-bg: var(--paper);
        --bs-body-color: var(--ink);
        --bs-secondary-color: var(--ink-soft);
      }
      html.tema-gelap {
        color-scheme: dark;
        --paper: #15120f;
        --card: #231f1b;
        --ink: #f1ebdf;
        --ink-soft: #b9b1a4;
      }
      body {
        font-family: "DM Sans", system-ui, sans-serif;
        background-color: var(--paper);
        background-image: radial-gradient(rgba(28, 25, 23, 0.12) 1.2px, transparent 1.4px);
        background-size: 22px 22px;
        min-height: 100vh;
      }
      .tema-gelap body {
        background-image: radial-gradient(rgba(241, 235, 223, 0.13) 1.2px, transparent 1.4px);
      }
      .card-login {
        background: var(--card);
        color: var(--ink);
        border: 2px solid var(--ink) !important;
        box-shadow: 8px 8px 0 var(--ink) !important;
      }
      .card-login .bi-person-circle {
        color: var(--tomato);
      }
      .judul-login {
        font-family: "Bricolage Grotesque", system-ui, sans-serif;
        font-weight: 800;
        font-size: 1.4rem;
        letter-spacing: -0.02em;
        margin-bottom: 0.2rem;
      }
      .card-login hr {
        border-top: 2px dashed var(--ink);
        opacity: 0.35;
      }
      .card-login .form-control {
        background: var(--paper);
        color: var(--ink);
        border: 2px solid var(--ink);
      }
      .card-login .form-control::placeholder {
        color: var(--ink-soft);
      }
      .card-login .form-control:focus {
        border-color: var(--tomato);
        box-shadow: 0 0 0 0.25rem rgba(255, 91, 58, 0.25);
      }
      .btn-login {
        background: var(--tomato);
        color: #fff;
        font-weight: 700;
        border: 2px solid var(--ink);
        box-shadow: 4px 4px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .btn-login:hover,
      .btn-login:focus-visible {
        background: var(--tomato);
        color: #fff;
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 var(--ink);
      }
      .link-kembali {
        color: var(--ink);
        font-weight: 500;
      }
      @media (prefers-reduced-motion: reduce) {
        .btn-login {
          transition: none;
        }
        .btn-login:hover {
          transform: none;
        }
      }
    </style>
  </head>
  <body>
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card card-login border-0 shadow rounded-5">
            <div class="card-body p-4">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p class="judul-login">Catatan Ngoding</p>
                <p class="small text-body-secondary mb-0">Login admin daily journal</p>
                <hr />
              </div>
              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                  autocomplete="username"
                />

                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                  autocomplete="current-password"
                />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-login rounded-4">Login</button>
                </div>
              </form>

              <?php
              //tampilkan pesan kalau login gagal (hasil pengecekan di bagian atas file)
              if ($pesanGagal != "") {
                  echo '<div class="alert alert-danger rounded-4 mb-0" role="alert">'
                      . '<i class="bi bi-x-circle-fill"></i> ' . htmlspecialchars($pesanGagal) . '</div>';
              }
              ?>

              <div class="text-center mt-3">
                <a href="index.php" class="link-kembali small"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      //validasi di sisi client: username dan password tidak boleh kosong
      document.getElementById("loginForm").addEventListener("submit", function (event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        // Cek username kosong
        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault(); // stop submit (stop kirim data dari form ke server)
          return;
        }

        // Cek password kosong
        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault(); // stop submit (stop kirim data dari form ke server)
          return;
        }

        // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
      });
    </script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
