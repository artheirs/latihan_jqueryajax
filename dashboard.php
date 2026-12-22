<?php
// hanya boleh dipanggil lewat admin.php oleh user yang sudah login
if (!isset($_SESSION['username'])) {
    exit;
}

//query untuk mengambil data article
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);

//menghitung jumlah baris data article
$jumlah_article = $hasil1->num_rows;
?>
<p class="mt-3">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b>.</p>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-2">
    <div class="col">
        <div class="card kotak mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bi bi-newspaper"></i> Article</h5>
                    <span class="badge rounded-pill text-bg-danger fs-2"><?= $jumlah_article ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
