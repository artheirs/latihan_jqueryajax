<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Catatan Ngoding - Daily Journal</title>
    <script>
      // pulihkan tema pilihan pengunjung sebelum halaman digambar, supaya tidak berkedip terang dulu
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
      /* ---------- tema buku catatan: kertas krem, tinta hitam, stiker warna ---------- */
      :root {
        --paper: #f7f2e8;
        --card: #fffdf8;
        --ink: #1c1917;
        --ink-soft: #57534e;
        --tomato: #ff5b3a;
        --mustard: #f5b82e;
        --mint: #3cb98b;
        --sky: #4f8cff;
        --bs-body-bg: var(--paper);
        --bs-body-color: var(--ink);
        --bs-secondary-color: var(--ink-soft);
        --bs-border-color: var(--ink);
        --font-judul: "Bricolage Grotesque", system-ui, sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, monospace;
      }
      html {
        scroll-behavior: smooth;
      }
      /* layar lebar (laptop besar, monitor full HD ke atas): huruf ikut membesar dan container melebar,
         supaya isi halaman tidak mengumpul kecil di tengah */
      @media (min-width: 1400px) {
        html {
          font-size: clamp(16px, calc(16px + (100vw - 1400px) * 0.0038), 21px);
        }
        .container {
          max-width: 1560px;
        }
      }
      @media (min-width: 1800px) {
        .container {
          max-width: 1720px;
        }
      }
      body {
        font-family: "DM Sans", system-ui, sans-serif;
        line-height: 1.6;
        background: var(--paper);
      }
      /* supaya bagian yang dituju berhenti tepat di bawah navbar yang menempel di atas;
         tinggi navbar diisi JavaScript (--tinggi-nav), 58px hanya cadangan */
      html {
        scroll-padding-top: var(--tinggi-nav, 58px);
      }
      h1,
      h2,
      h3,
      h5 {
        font-family: var(--font-judul);
        letter-spacing: -0.02em;
      }
      .judul {
        font-weight: 800;
        font-size: clamp(2rem, 3.6vw, 3.4rem);
        line-height: 1.05;
      }
      .nomor {
        display: inline-block;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        background: var(--ink);
        color: var(--paper);
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
      }
      .stabilo {
        background: linear-gradient(transparent 58%, var(--mustard) 58% 92%, transparent 92%);
        padding: 0 0.12em;
      }

      /* ---------- navbar ---------- */
      .navbar {
        background: var(--paper);
        border-bottom: 2px solid var(--ink);
      }
      .navbar-brand {
        --bs-navbar-brand-color: var(--ink);
        --bs-navbar-brand-hover-color: var(--ink);
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.95rem;
      }
      .navbar-brand .tag {
        background: var(--tomato);
        color: #fff;
        border: 2px solid var(--ink);
        border-radius: 8px;
        padding: 0.05rem 0.4rem;
        margin-right: 0.35rem;
        box-shadow: 2px 2px 0 var(--ink);
      }
      .navbar .nav-link {
        font-weight: 500;
        color: var(--ink);
        border-radius: 8px;
        transition: background 0.15s ease-out;
      }
      .navbar .nav-link:hover {
        background: rgba(245, 184, 46, 0.45);
      }
      .navbar .link-login {
        font-weight: 700;
      }
      .navbar .link-login .bi {
        color: var(--tomato);
      }
      .navbar-toggler {
        border: 2px solid var(--ink);
        box-shadow: 2px 2px 0 var(--ink);
      }

      /* ---------- tombol ---------- */
      .btn-tinta {
        background: var(--tomato);
        color: #fff;
        font-weight: 700;
        border: 2px solid var(--ink);
        border-radius: 12px;
        box-shadow: 4px 4px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .btn-tinta:hover {
        color: #fff;
        background: var(--tomato);
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 var(--ink);
      }
      .btn-kertas {
        background: var(--card);
        color: var(--ink);
        font-weight: 700;
        border: 2px solid var(--ink);
        border-radius: 12px;
        box-shadow: 4px 4px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .btn-kertas:hover {
        color: var(--ink);
        background: var(--mustard);
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 var(--ink);
      }

      /* ---------- hero ---------- */
      #hero {
        background-color: var(--paper);
        background-image: radial-gradient(rgba(28, 25, 23, 0.16) 1.2px, transparent 1.4px);
        background-size: 22px 22px;
        border-bottom: 2px solid var(--ink);
      }
      @media (min-width: 768px) {
        #hero {
          min-height: calc(100vh - 58px);
          display: flex;
          align-items: center;
        }
        #hero > .container {
          width: 100%;
        }
      }
      .hero-title {
        font-weight: 800;
        font-size: clamp(2.5rem, 5.6vw, 5.6rem);
        line-height: 1;
        letter-spacing: -0.035em;
      }
      .stiker {
        display: inline-block;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.8rem;
        background: var(--mint);
        color: var(--ink);
        border: 2px solid var(--ink);
        border-radius: 8px;
        padding: 0.2rem 0.6rem;
        box-shadow: 3px 3px 0 var(--ink);
        transform: rotate(-3deg);
      }
      .polaroid {
        position: relative;
        background: #fff;
        border: 2px solid var(--ink);
        padding: 0.75rem 0.75rem 2.6rem;
        box-shadow: 8px 8px 0 var(--ink);
        transform: rotate(2deg);
        width: 100%;
        max-width: 30rem;
      }
      .polaroid::before {
        content: "";
        position: absolute;
        top: -14px;
        left: 50%;
        width: 110px;
        height: 28px;
        transform: translateX(-50%) rotate(-3deg);
        background: rgba(245, 184, 46, 0.8);
        border: 1px solid rgba(28, 25, 23, 0.25);
      }
      .polaroid .keterangan {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0.7rem;
        text-align: center;
        font-family: var(--font-mono);
        font-size: 0.78rem;
        color: var(--ink-soft);
      }

      /* ---------- kartu article ---------- */
      .card-article {
        --bs-card-bg: var(--card);
        --bs-card-border-color: var(--ink);
        --bs-card-border-width: 2px;
        --bs-card-border-radius: 16px;
        --bs-card-inner-border-radius: 13px;
        box-shadow: 6px 6px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .card-article:hover {
        transform: translate(-3px, -3px);
        box-shadow: 9px 9px 0 var(--ink);
      }
      .card-article .card-title {
        font-size: 1.1rem;
      }
      .card-article .card-text {
        font-size: 0.92rem;
        line-height: 1.5;
      }
      .card-article .card-img-top {
        border-bottom: 2px solid var(--ink);
      }
      .card-article .tag-pertemuan {
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.75rem;
        background: var(--mustard);
        border: 2px solid var(--ink);
        border-radius: 6px;
        padding: 0.1rem 0.5rem;
      }

      /* ---------- gallery (pita gelap) ---------- */
      #gallery {
        background: var(--ink);
        color: var(--paper);
        --bs-secondary-color: rgba(247, 242, 232, 0.7);
        border-block: 2px solid var(--ink);
      }
      #gallery .nomor {
        background: var(--paper);
        color: var(--ink);
      }
      /* di latar gelap, stabilo diisi penuh supaya teks gelapnya tetap terbaca */
      #gallery .stabilo {
        background: var(--mustard);
        color: var(--ink);
        padding: 0 0.2em;
        border-radius: 6px;
      }
      .bingkai-galeri {
        border: 3px solid var(--paper);
        border-radius: 18px;
        box-shadow: 8px 8px 0 var(--tomato);
        overflow: hidden;
        background: var(--ink);
      }
      .bar-galeri {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.85rem 1.1rem;
        border-top: 3px solid var(--paper);
        background: #2a2622;
        text-align: left;
      }
      .bar-galeri .hitung {
        flex: none;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.85rem;
        background: var(--mustard);
        color: var(--ink);
        border-radius: 6px;
        padding: 0.15rem 0.55rem;
      }
      .daftar-galeri {
        display: grid;
        gap: 0.9rem;
      }
      .item-galeri {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        width: 100%;
        text-align: left;
        color: var(--paper);
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(247, 242, 232, 0.55);
        border-radius: 14px;
        padding: 0.55rem 0.8rem 0.55rem 0.55rem;
        transition: transform 0.15s ease-out, background 0.15s ease-out, border-color 0.15s ease-out;
      }
      .item-galeri:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--paper);
      }
      .item-galeri img {
        flex: none;
        width: 6rem;
        height: 3.4rem;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid var(--paper);
      }
      .item-galeri .no {
        flex: none;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--mustard);
      }
      .item-galeri strong {
        display: block;
        font-family: var(--font-judul);
        font-size: 1.02rem;
        line-height: 1.2;
      }
      .item-galeri small {
        display: block;
        line-height: 1.35;
        color: rgba(247, 242, 232, 0.72);
      }
      .item-galeri.aktif {
        background: var(--mustard);
        color: var(--ink);
        border-color: var(--paper);
        box-shadow: 5px 5px 0 var(--tomato);
        transform: translate(-2px, -2px);
      }
      .item-galeri.aktif .no,
      .item-galeri.aktif small {
        color: var(--ink);
      }
      .item-galeri.aktif img {
        border-color: var(--ink);
      }

      /* ---------- kartu jadwal ---------- */
      .card-hari {
        --hue: #9db9ff;
        --bs-card-bg: var(--card);
        --bs-card-border-color: var(--ink);
        --bs-card-border-width: 2px;
        --bs-card-border-radius: 16px;
        --bs-card-inner-border-radius: 13px;
        position: relative;
        box-shadow: 6px 6px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .card-hari:hover {
        transform: translate(-3px, -3px);
        box-shadow: 9px 9px 0 var(--ink);
      }
      .card-hari .card-header {
        background: var(--hue);
        border-bottom: 2px solid var(--ink);
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        text-align: center;
        padding: 0.7rem 1rem;
        color: var(--ink);
      }
      .sesi {
        border-left: 5px solid var(--hue);
        background: #fff;
        border-top: 1px solid rgba(28, 25, 23, 0.15);
        border-right: 1px solid rgba(28, 25, 23, 0.15);
        border-bottom: 1px solid rgba(28, 25, 23, 0.15);
        border-radius: 4px 10px 10px 4px;
        padding: 0.65rem 0.8rem;
        text-align: left;
      }
      .sesi + .sesi {
        margin-top: 0.75rem;
      }
      .sesi .jam {
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.85rem;
      }
      .sesi .mk {
        font-weight: 700;
        line-height: 1.25;
        margin-block: 0.15rem;
      }
      .sesi .ruang {
        font-size: 0.85rem;
        color: var(--ink-soft);
      }
      /* kartu hari ini disorot lewat JavaScript */
      .card-hari.hari-ini {
        box-shadow: 6px 6px 0 var(--tomato);
        border-color: var(--ink);
      }
      .card-hari.hari-ini:hover {
        box-shadow: 9px 9px 0 var(--tomato);
      }
      .badge-hari {
        position: absolute;
        top: -14px;
        right: -10px;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        background: var(--tomato);
        color: #fff;
        border: 2px solid var(--ink);
        border-radius: 8px;
        padding: 0.15rem 0.5rem;
        box-shadow: 2px 2px 0 var(--ink);
        transform: rotate(5deg);
      }

      /* ---------- profil: kartu mahasiswa ---------- */
      /* bagian terakhir: setinggi sisa layar di atas footer, supaya menu Profile bisa berhenti pas di bawah navbar */
      #profile {
        min-height: calc(100vh - var(--tinggi-nav, 58px) - var(--tinggi-footer, 140px));
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #dff3e8;
        border-top: 2px solid var(--ink);
        border-bottom: 2px solid var(--ink);
      }
      #profile > .container {
        width: 100%;
      }
      .kartu-profil {
        background: var(--card);
        border: 2px solid var(--ink);
        border-radius: 20px;
        box-shadow: 8px 8px 0 var(--ink);
        overflow: hidden;
      }
      .kartu-profil .pita {
        background: var(--sky);
        border-bottom: 2px solid var(--ink);
        color: #fff;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 0.55rem 1.25rem;
        display: flex;
        justify-content: space-between;
      }
      /* foto profil: dibulatkan lewat CSS, file aslinya tidak diubah */
      .foto-profil {
        width: 12rem;
        height: 12rem;
        border: 3px solid var(--ink);
        box-shadow: 6px 6px 0 var(--mustard);
      }
      .foto-profil img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 20%;
        transform: scale(1.2);
        transform-origin: 50% 25%;
      }
      .tabel-profil {
        --bs-table-bg: transparent;
        --bs-table-color: var(--ink);
        --bs-table-border-color: rgba(28, 25, 23, 0.35);
      }
      .tabel-profil tr {
        border-bottom: 1px dashed rgba(28, 25, 23, 0.4);
      }
      .tabel-profil tr:last-child {
        border-bottom: 0;
      }
      .tabel-profil th,
      .tabel-profil td {
        padding-block: 0.65rem;
        border-bottom-width: 0;
      }
      .tabel-profil th {
        font-family: var(--font-mono);
        font-size: 0.85rem;
      }
      .tabel-profil a {
        color: inherit;
        text-decoration-color: var(--tomato);
        text-decoration-thickness: 2px;
      }
      .tabel-profil a:hover {
        background: var(--mustard);
      }
      @media (max-width: 575.98px) {
        .tabel-profil {
          font-size: 0.9rem;
        }
        .tabel-profil th,
        .tabel-profil td {
          padding-inline: 0.25rem;
        }
      }

      /* ---------- footer ---------- */
      footer {
        background: var(--ink);
        color: var(--paper);
      }
      footer a {
        color: var(--paper);
        transition: color 0.15s ease-out;
      }
      footer a:hover {
        color: var(--mustard);
      }

      /* ---------- tugas JavaScript: tanggal dan jam, scroll to top, theme switcher ---------- */
      .waktu-sekarang {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-family: var(--font-mono);
        font-weight: 700;
        font-size: 0.9rem;
        background: var(--card);
        border: 2px solid var(--ink);
        border-radius: 10px;
        padding: 0.35rem 0.8rem;
        box-shadow: 3px 3px 0 var(--ink);
      }
      .btn-tema {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 700;
        font-size: 0.9rem;
        border: 2px solid var(--ink);
        border-radius: 10px;
        padding: 0.3rem 0.8rem;
        box-shadow: 2px 2px 0 var(--ink);
        transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
      }
      .btn-tema:hover {
        transform: translate(-1px, -1px);
        box-shadow: 3px 3px 0 var(--ink);
      }
      /* tombol Dark selalu gelap, tombol Light selalu terang, apa pun tema yang sedang aktif */
      #btnGelap {
        background: #1c1917;
        color: #f7f2e8;
      }
      #btnTerang {
        background: #f5b82e;
        color: #1c1917;
      }
      .btn-tema[aria-pressed="true"] {
        transform: translate(2px, 2px);
        box-shadow: none;
        outline: 2px solid var(--tomato);
        outline-offset: 2px;
      }
      .tombol-atas {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        z-index: 1030;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #fff;
        background: var(--tomato);
        border: 2px solid var(--ink);
        border-radius: 50%;
        box-shadow: 3px 3px 0 var(--ink);
        opacity: 0;
        visibility: hidden;
        transform: translateY(12px);
        transition: opacity 0.2s ease-out, transform 0.2s ease-out, visibility 0.2s;
      }
      .tombol-atas.tampil {
        opacity: 1;
        visibility: visible;
        transform: none;
      }
      .tombol-atas:hover {
        transform: translate(-2px, -2px);
        box-shadow: 5px 5px 0 var(--ink);
      }

      /* tema gelap: JavaScript menambah kelas tema-gelap pada elemen html, lalu variabel warna di bawah ini menggantikan yang terang */
      html.tema-gelap {
        color-scheme: dark;
        --paper: #15120f;
        --card: #231f1b;
        --ink: #f1ebdf;
        --ink-soft: #b9b1a4;
      }
      .tema-gelap #gallery,
      .tema-gelap footer {
        --paper: #f7f2e8;
        --ink: #0c0a09;
      }
      .tema-gelap #hero {
        background-image: radial-gradient(rgba(241, 235, 223, 0.13) 1.2px, transparent 1.4px);
      }
      .tema-gelap .polaroid {
        background: #2c2722;
      }
      .tema-gelap #profile {
        background: #13251c;
      }
      .tema-gelap .sesi {
        background: #2c2722;
        border-color: rgba(241, 235, 223, 0.18);
        border-left-color: var(--hue);
      }
      .tema-gelap .navbar-toggler-icon {
        filter: invert(1);
      }
      .tema-gelap .tabel-profil {
        --bs-table-border-color: rgba(241, 235, 223, 0.3);
      }
      .tema-gelap .tabel-profil tr {
        border-bottom-color: rgba(241, 235, 223, 0.35);
      }
      /* di latar gelap, stabilo diisi penuh supaya teks gelapnya tetap terbaca */
      .tema-gelap .stabilo {
        background: var(--mustard);
        padding: 0 0.2em;
        border-radius: 6px;
      }
      /* elemen berlatar warna cerah tetap memakai teks gelap */
      .tema-gelap .stabilo,
      .tema-gelap .stiker,
      .tema-gelap .tag-pertemuan,
      .tema-gelap .card-hari .card-header,
      .tema-gelap .btn-kertas:hover {
        color: #1c1917;
      }

      /* ---------- muncul halus saat di-scroll (JS menambah kelas js-reveal) ---------- */
      .js-reveal [data-reveal] {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.45s ease-out, transform 0.45s ease-out;
      }
      .js-reveal [data-reveal].tampil {
        opacity: 1;
        transform: none;
      }
      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto;
        }
        .card-hari,
        .card-article,
        .item-galeri,
        .btn-tinta,
        .btn-kertas,
        .js-reveal [data-reveal] {
          transition: none;
        }
        .card-hari:hover,
        .card-article:hover,
        .item-galeri.aktif,
        .btn-tinta:hover,
        .btn-kertas:hover {
          transform: none;
        }
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#"><span class="tag">&lt;/&gt;</span>catatan_ngoding</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
          </ul>
          <div class="d-flex gap-2 mb-3 mb-lg-0 ms-lg-3">
            <button type="button" id="btnGelap" class="btn-tema" aria-pressed="false">
              <i class="bi bi-moon-stars-fill"></i> Dark
            </button>
            <button type="button" id="btnTerang" class="btn-tema" aria-pressed="true">
              <i class="bi bi-sun-fill"></i> Light
            </button>
          </div>
          <!-- menu login admin di pojok kanan atas (tugas PHP Dasar) -->
          <ul class="navbar-nav ms-lg-2 mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link link-login" href="login.php" target="_blank">
                <i class="bi bi-box-arrow-in-right"></i> Login
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center text-md-start px-3 py-5">
      <div class="container pt-lg-2 pb-lg-4">
        <div class="row align-items-center g-5">
          <div class="col-md-7">
            <span class="stiker mb-4">pertemuan 1 - 6</span>
            <h1 class="hero-title mt-3">
              Belajar web, <span class="stabilo">dicatat</span> tiap minggu.
            </h1>
            <p class="lead mt-4" style="max-width: 36rem">
              Buku harian seorang mahasiswa yang lagi belajar Pemrograman Berbasis Web: dari HTML sampai Bootstrap,
              lengkap dengan jadwal kuliah dan profil penulisnya.
            </p>
            <p class="waktu-sekarang mt-4 mb-0">
              <i class="bi bi-clock"></i> <span id="tanggalJam">--, -- ---- ---- | --:--:--</span>
            </p>
            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 mt-4">
              <a href="#article" class="btn btn-tinta btn-lg px-4">Lihat catatan</a>
              <a href="#schedule" class="btn btn-kertas btn-lg px-4">Jadwal kuliah</a>
            </div>
          </div>
          <div class="col-md-5 d-flex justify-content-center justify-content-md-end">
            <div class="polaroid">
              <img
                src="img/banner.jpg"
                class="img-fluid d-block w-100"
                alt="Ilustrasi jendela editor berisi potongan kode HTML"
              />
              <div class="keterangan">catatan_ngoding/index.php</div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="px-3 py-5">
      <div class="container pt-lg-2 pb-lg-4" style="max-width: 60rem">
        <div data-reveal>
          <span class="nomor mb-3">01 / article</span>
          <h2 class="judul pb-4 mt-2">Catatan dari tiap <span class="stabilo">pertemuan</span></h2>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center" data-reveal>
          <?php
          // data article diambil dari database, yang terbaru tampil lebih dulu
          $hasil = $conn->query("SELECT * FROM article ORDER BY tanggal DESC");
          while ($row = $hasil->fetch_assoc()) {
          ?>
          <div class="col">
            <div class="card card-article h-100">
              <?php if ($row["gambar"] != '' && is_file('img/' . basename($row["gambar"]))) { ?>
              <img
                src="img/<?= htmlspecialchars(basename($row["gambar"])) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($row["judul"]) ?>"
              />
              <?php } ?>
              <div class="card-body">
                <span class="tag-pertemuan"><?= date("d/m/Y", strtotime($row["tanggal"])) ?></span>
                <h5 class="card-title mt-3"><?= htmlspecialchars($row["judul"]) ?></h5>
                <p class="card-text"><?= htmlspecialchars($row["isi"]) ?></p>
              </div>
            </div>
          </div>
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="px-3 py-5">
      <div class="container pt-lg-2 pb-lg-4">
        <div data-reveal>
          <span class="nomor mb-3">02 / gallery</span>
          <h2 class="judul pb-4 mt-2"><span class="stabilo">Contoh</span> visual Bootstrap</h2>
        </div>
        <div class="row g-4 align-items-center" data-reveal>
          <div class="col-lg-7">
            <div class="bingkai-galeri">
              <div id="carouselGallery" class="carousel slide" data-bs-theme="dark">
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img
                      src="img/gallery1_grid.jpg"
                      class="d-block w-100 h-auto"
                      width="1200"
                      height="560"
                      alt="Grid 12 kolom dengan contoh col-4, col-2, col-8, dan col-3"
                    />
                  </div>
                  <div class="carousel-item">
                    <img
                      src="img/gallery2_breakpoint.jpg"
                      class="d-block w-100 h-auto"
                      width="1200"
                      height="560"
                      alt="Tampilan satu kolom di layar HP dan tiga kolom di layar lebar"
                    />
                  </div>
                  <div class="carousel-item">
                    <img
                      src="img/gallery3_navbar.jpg"
                      class="d-block w-100 h-auto"
                      width="1200"
                      height="560"
                      alt="Navbar berjajar di layar lebar dan berubah jadi tombol di layar kecil"
                    />
                  </div>
                  <div class="carousel-item">
                    <img
                      src="img/gallery4_card.jpg"
                      class="d-block w-100 h-auto"
                      width="1200"
                      height="560"
                      alt="Tiga card berisi gambar, judul, teks, dan footer"
                    />
                  </div>
                  <div class="carousel-item">
                    <img
                      src="img/gallery5_hero.jpg"
                      class="d-block w-100 h-auto"
                      width="1200"
                      height="560"
                      alt="Bagian hero dengan teks di kiri dan gambar di kanan"
                    />
                  </div>
                </div>
                <button
                  class="carousel-control-prev"
                  type="button"
                  data-bs-target="#carouselGallery"
                  data-bs-slide="prev"
                >
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button
                  class="carousel-control-next"
                  type="button"
                  data-bs-target="#carouselGallery"
                  data-bs-slide="next"
                >
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
              <div class="bar-galeri" aria-live="polite">
                <span class="hitung" id="galeriHitung">01 / 05</span>
                <div>
                  <div class="fw-bold" id="galeriJudul">Grid 12 kolom</div>
                  <div class="small" id="galeriDesc">Kolom dibagi 12 bagian: col-4, col-2, col-8, dan col-3.</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="daftar-galeri">
              <button
                type="button"
                class="item-galeri aktif"
                data-bs-target="#carouselGallery"
                data-bs-slide-to="0"
                data-judul="Grid 12 kolom"
                data-desc="Kolom dibagi 12 bagian: col-4, col-2, col-8, dan col-3."
                aria-current="true"
              >
                <img src="img/gallery1_grid.jpg" width="1200" height="560" alt="" />
                <span class="no">01</span>
                <span><strong>Grid 12 kolom</strong><small>Kolom dibagi 12 bagian: col-4, col-2, col-8, dan col-3.</small></span>
              </button>
              <button
                type="button"
                class="item-galeri"
                data-bs-target="#carouselGallery"
                data-bs-slide-to="1"
                data-judul="Breakpoint"
                data-desc="Satu kolom di layar HP, tiga kolom di layar lebar."
                
              >
                <img src="img/gallery2_breakpoint.jpg" width="1200" height="560" alt="" />
                <span class="no">02</span>
                <span><strong>Breakpoint</strong><small>Satu kolom di layar HP, tiga kolom di layar lebar.</small></span>
              </button>
              <button
                type="button"
                class="item-galeri"
                data-bs-target="#carouselGallery"
                data-bs-slide-to="2"
                data-judul="Navbar"
                data-desc="Berjajar di layar lebar, berubah jadi tombol di layar kecil."
                
              >
                <img src="img/gallery3_navbar.jpg" width="1200" height="560" alt="" />
                <span class="no">03</span>
                <span><strong>Navbar</strong><small>Berjajar di layar lebar, berubah jadi tombol di layar kecil.</small></span>
              </button>
              <button
                type="button"
                class="item-galeri"
                data-bs-target="#carouselGallery"
                data-bs-slide-to="3"
                data-judul="Card"
                data-desc="Gambar, judul, teks, dan footer dalam satu kartu."
                
              >
                <img src="img/gallery4_card.jpg" width="1200" height="560" alt="" />
                <span class="no">04</span>
                <span><strong>Card</strong><small>Gambar, judul, teks, dan footer dalam satu kartu.</small></span>
              </button>
              <button
                type="button"
                class="item-galeri"
                data-bs-target="#carouselGallery"
                data-bs-slide-to="4"
                data-judul="Hero"
                data-desc="Teks di kiri, gambar di kanan."
                
              >
                <img src="img/gallery5_hero.jpg" width="1200" height="560" alt="" />
                <span class="no">05</span>
                <span><strong>Hero</strong><small>Teks di kiri, gambar di kanan.</small></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="px-3 py-5">
      <div class="container pt-lg-2 pb-lg-4">
        <div data-reveal>
          <span class="nomor mb-3">03 / schedule</span>
          <h2 class="judul mt-2">Jadwal <span class="stabilo">Kuliah</span></h2>
          <p class="text-body-secondary pb-4 mt-3">9 mata kuliah, 24 SKS, satu minggu penuh.</p>
        </div>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-start" data-reveal>
          <div class="col">
            <div id="hari-senin" class="card card-hari h-100" style="--hue: #9db9ff">
              <div class="card-header">Senin</div>
              <div class="card-body">
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 15.30 - 18.00</div>
                  <div class="mk">Sistem Terdistribusi</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 18.30 - 21.00</div>
                  <div class="mk">Kriptografi</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-selasa" class="card card-hari h-100" style="--hue: #8fe3b8">
              <div class="card-header">Selasa</div>
              <div class="card-body">
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 16.20 - 18.00</div>
                  <div class="mk">Basis Data</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 18.30 - 20.10</div>
                  <div class="mk">Pemrograman Berbasis Web</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-rabu" class="card card-hari h-100" style="--hue: #ff9bab">
              <div class="card-header">Rabu</div>
              <div class="card-body">
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 12.30 - 15.00</div>
                  <div class="mk">Probabilitas dan Statistik</div>
                  <div class="ruang"><i class="bi bi-geo-alt"></i> Ruang H.4.3</div>
                </div>
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 16.20 - 18.00</div>
                  <div class="mk">Basis Data</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-kamis" class="card card-hari h-100" style="--hue: #ffd166">
              <div class="card-header">Kamis</div>
              <div class="card-body">
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 15.30 - 18.00</div>
                  <div class="mk">Logika Informatika</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 18.30 - 20.10</div>
                  <div class="mk">Keterampilan Interpersonal</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-jumat" class="card card-hari h-100" style="--hue: #8ee3f5">
              <div class="card-header">Jumat</div>
              <div class="card-body">
                <div class="py-4 text-center text-body-secondary">
                  <i class="bi bi-cup-hot fs-3 d-block"></i>
                  Tidak ada jadwal
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-sabtu" class="card card-hari h-100" style="--hue: #d6d3cc">
              <div class="card-header">Sabtu</div>
              <div class="card-body">
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 07.00 - 08.40</div>
                  <div class="mk">Bimbingan Karir</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
                <div class="sesi">
                  <div class="jam"><i class="bi bi-clock"></i> 12.30 - 14.10</div>
                  <div class="mk">Tugas Akhir 1</div>
                  <div class="ruang"><i class="bi bi-laptop"></i> Kulino</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div id="hari-minggu" class="card card-hari h-100" style="--hue: #d4b8ff">
              <div class="card-header">Minggu</div>
              <div class="card-body">
                <div class="py-4 text-center text-body-secondary">
                  <i class="bi bi-cup-hot fs-3 d-block"></i>
                  Tidak ada jadwal
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="py-5 px-3 px-md-5">
      <div class="container pt-lg-2 pb-lg-4">
        <div data-reveal>
          <span class="nomor mb-3">04 / profile</span>
          <h2 class="judul pb-4 mt-2">Profil <span class="stabilo">Mahasiswa</span></h2>
        </div>
        <div class="kartu-profil" data-reveal>
          <div class="pita"><span>Kartu Mahasiswa</span><span>FIK - Udinus</span></div>
          <div class="p-3 p-md-5">
            <div class="row align-items-center justify-content-center">
              <div class="col-12 col-md-4 d-flex justify-content-center justify-content-md-end">
                <div class="foto-profil rounded-circle overflow-hidden">
                  <img src="img/foto_ridho.jpg" alt="Foto Ar Ridho Fadillah" />
                </div>
              </div>
              <div class="col-12 col-md-8 col-lg-7 mt-4 mt-md-0">
                <h3 class="text-center text-md-start fw-bold mb-0">Ar Ridho Fadillah</h3>
                <p class="text-center text-md-start text-body-secondary mb-2">
                  Mahasiswa Universitas Dian Nuswantoro
                </p>
                <table class="table tabel-profil align-middle mb-0">
                  <tbody>
                  <tr>
                    <th scope="row" class="fw-bold text-nowrap" style="width: 1%">
                      <i class="bi bi-person-vcard me-1"></i> NIM
                    </th>
                    <td class="text-break">A11.2020.12772</td>
                  </tr>
                  <tr>
                    <th scope="row" class="fw-bold text-nowrap" style="width: 1%">
                      <i class="bi bi-mortarboard me-1"></i> Program Studi
                    </th>
                    <td class="text-break">Teknik Informatika</td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="#" aria-label="Instagram"><i class="bi bi-instagram h2 p-2"></i></a>
        <a href="#" aria-label="GitHub"><i class="bi bi-github h2 p-2"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp h2 p-2"></i></a>
      </div>
      <div style="font-family: var(--font-mono)">Ar Ridho Fadillah &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- scroll to top -->
    <button type="button" id="tombolAtas" class="tombol-atas" aria-label="Kembali ke atas halaman">
      <i class="bi bi-arrow-up"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script>
      // tinggi navbar dipakai CSS (scroll-padding-top) agar tujuan menu berhenti pas di bawahnya
      const navbar = document.querySelector(".navbar");
      const footer = document.querySelector("footer");
      const ukurNavbar = () => {
        const root = document.documentElement.style;
        root.setProperty("--tinggi-nav", navbar.offsetHeight + "px");
        root.setProperty("--tinggi-footer", footer.offsetHeight + "px");
      };
      ukurNavbar();
      window.addEventListener("resize", ukurNavbar);

      // galeri: daftar thumbnail dan keterangan mengikuti slide yang sedang tampil
      const galeri = document.getElementById("carouselGallery");
      const itemGaleri = [...document.querySelectorAll(".item-galeri")];
      const tampilkanSlide = (i) => {
        itemGaleri.forEach((el, n) => {
          el.classList.toggle("aktif", n === i);
          if (n === i) el.setAttribute("aria-current", "true");
          else el.removeAttribute("aria-current");
        });
        document.getElementById("galeriHitung").textContent = "0" + (i + 1) + " / 0" + itemGaleri.length;
        document.getElementById("galeriJudul").textContent = itemGaleri[i].dataset.judul;
        document.getElementById("galeriDesc").textContent = itemGaleri[i].dataset.desc;
      };
      galeri.addEventListener("slide.bs.carousel", (e) => tampilkanSlide(e.to));

      // sorot kartu jadwal sesuai hari di perangkat pengunjung
      const hari = ["minggu", "senin", "selasa", "rabu", "kamis", "jumat", "sabtu"];
      const kartu = document.getElementById("hari-" + hari[new Date().getDay()]);
      if (kartu) {
        kartu.classList.add("hari-ini");
        kartu.insertAdjacentHTML("beforeend", '<span class="badge-hari">Hari ini</span>');
      }

      // bagian halaman muncul pelan saat masuk layar; dilewati jika pengunjung memilih mengurangi animasi
      const kurangiGerak = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      if (!kurangiGerak && "IntersectionObserver" in window) {
        document.documentElement.classList.add("js-reveal");
        const pengamat = new IntersectionObserver(
          (daftar) => {
            daftar.forEach((item) => {
              if (item.isIntersecting) {
                item.target.classList.add("tampil");
                pengamat.unobserve(item.target);
              }
            });
          },
          { threshold: 0.1 }
        );
        document.querySelectorAll("[data-reveal]").forEach((el) => pengamat.observe(el));
      }

      // ---------- tugas 7: tanggal dan jam ----------
      // object Date dibaca per bagian (getDay, getDate, getHours, dan seterusnya), lalu diperbarui tiap detik
      const namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
      const namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
      const dua = (angka) => String(angka).padStart(2, "0");
      const elemenWaktu = document.getElementById("tanggalJam");
      function perbaruiWaktu() {
        const waktu = new Date();
        elemenWaktu.innerText =
          namaHari[waktu.getDay()] + ", " + waktu.getDate() + " " + namaBulan[waktu.getMonth()] + " " + waktu.getFullYear() +
          " | " + dua(waktu.getHours()) + ":" + dua(waktu.getMinutes()) + ":" + dua(waktu.getSeconds());
      }
      perbaruiWaktu();
      setInterval(perbaruiWaktu, 1000);

      // ---------- tugas 7: scroll to top ----------
      // tombol baru muncul setelah halaman di-scroll lebih dari 300 px
      const tombolAtas = document.getElementById("tombolAtas");
      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) tombolAtas.classList.add("tampil");
        else tombolAtas.classList.remove("tampil");
      });
      tombolAtas.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: kurangiGerak ? "auto" : "smooth" });
      });

      // ---------- tugas 7: theme switcher ----------
      // classList.add / classList.remove (materi Manipulasi CSS) memasang atau mencabut kelas tema-gelap di <html>
      const btnGelap = document.getElementById("btnGelap");
      const btnTerang = document.getElementById("btnTerang");
      function pilihTema(gelap) {
        if (gelap) document.documentElement.classList.add("tema-gelap");
        else document.documentElement.classList.remove("tema-gelap");
        btnGelap.setAttribute("aria-pressed", gelap);
        btnTerang.setAttribute("aria-pressed", !gelap);
        try {
          localStorage.setItem("tema-journal", gelap ? "gelap" : "terang");
        } catch (e) {}
      }
      btnGelap.addEventListener("click", function () {
        pilihTema(true);
      });
      btnTerang.addEventListener("click", function () {
        pilihTema(false);
      });
      // sinkronkan keadaan awal tombol dengan tema yang dipulihkan di <head>
      const awalGelap = document.documentElement.classList.contains("tema-gelap");
      btnGelap.setAttribute("aria-pressed", awalGelap);
      btnTerang.setAttribute("aria-pressed", !awalGelap);
    </script>
  </body>
</html>
