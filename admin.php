<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

date_default_timezone_set('Asia/Jakarta');

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

//hanya halaman ini yang boleh di-include, supaya parameter page tidak bisa memanggil file lain
$halaman = array('dashboard', 'article');
$page = $_GET['page'] ?? 'dashboard';
if (!in_array($page, $halaman, true)) {
    $page = 'dashboard';
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin | Catatan Ngoding</title>
    <script>
      // ikut tema yang dipilih di halaman utama (Dark/Light)
      try {
        if (localStorage.getItem("tema-journal") === "gelap") {
          document.documentElement.classList.add("tema-gelap");
          document.documentElement.setAttribute("data-bs-theme", "dark");
        }
      } catch (e) {}
    </script>
    <link rel="icon" href="img/logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap"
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
    <!-- jQuery untuk AJAX -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
      :root {
        --paper: #f7f2e8;
        --card: #fffdf8;
        --ink: #1c1917;
      }
      html.tema-gelap {
        --paper: #15120f;
        --card: #231f1b;
        --ink: #f1ebdf;
      }
      body {
        font-family: "DM Sans", system-ui, sans-serif;
        background: var(--paper);
        color: var(--ink);
      }
      .navbar,
      footer {
        background: var(--card);
      }
      .navbar {
        border-bottom: 2px solid var(--ink);
      }
      footer {
        border-top: 2px solid var(--ink);
      }
      .navbar-brand,
      .judul-halaman {
        font-family: "Bricolage Grotesque", system-ui, sans-serif;
        font-weight: 800;
      }
      .judul-halaman {
        border-bottom: 2px dashed var(--ink);
      }
      .kotak {
        background: var(--card);
        border: 2px solid var(--ink);
        box-shadow: 6px 6px 0 var(--ink);
      }
    </style>
  </head>
  <body class="min-vh-100 d-flex flex-column">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm sticky-top">
      <div class="container">
        <a class="navbar-brand" href="index.php" target="_blank">Catatan Ngoding</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuAdmin">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link<?= $page == 'dashboard' ? ' active' : '' ?>" href="admin.php?page=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link<?= $page == 'article' ? ' active' : '' ?>" href="admin.php?page=article">Article</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fw-bold text-danger" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($_SESSION['username']) ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-4 p-md-5 flex-grow-1">
      <div class="container">
        <h4 class="judul-halaman pb-2 text-capitalize"><?= $page ?></h4>
        <?php include($page . ".php"); ?>
      </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
    <footer class="text-center p-3">
      <div>Ar Ridho Fadillah &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
