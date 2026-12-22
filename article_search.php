<?php
// dipanggil AJAX dari article.php, mengembalikan baris-baris tabel
session_start();

if (!isset($_SESSION['username'])) {
    http_response_code(403);
    exit;
}

include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

// beri warna pada bagian teks yang cocok dengan keyword, huruf besar/kecil asli dipertahankan
function sorot($teks, $keyword)
{
    $teks = (string) $teks;
    if ($keyword === '') {
        return htmlspecialchars($teks);
    }
    $potongan = preg_split('/(' . preg_quote($keyword, '/') . ')/iu', $teks, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($potongan === false) {
        return htmlspecialchars($teks);
    }
    $keluaran = '';
    foreach ($potongan as $i => $bagian) {
        $aman = htmlspecialchars($bagian);
        $keluaran .= ($i % 2 == 1) ? '<span class="bg-danger-subtle">' . $aman . '</span>' : $aman;
    }
    return $keluaran;
}

if ($hasil->num_rows == 0) {
    echo '<tr><td colspan="5" class="text-center py-4">Data tidak ditemukan</td></tr>';
}

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $id = (int) $row["id"];
    $ada_gambar = $row["gambar"] != '' && is_file('img/' . basename($row["gambar"]));
    $src = $ada_gambar ? 'img/' . htmlspecialchars(basename($row["gambar"])) : '';
?>
<tr>
    <td><?= $no++ ?></td>
    <td>
        <strong><?= sorot($row["judul"], $keyword) ?></strong>
        <br>pada : <?= sorot($row["tanggal"], $keyword) ?>
        <br>oleh : <?= sorot($row["username"], $keyword) ?>
    </td>
    <td><?= sorot($row["isi"], $keyword) ?></td>
    <td>
        <?php if ($ada_gambar) { ?>
            <img src="<?= $src ?>" class="img-fluid rounded" alt="Gambar Artikel">
        <?php } ?>
    </td>
    <td class="text-nowrap">
        <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $id ?>"><i class="bi bi-pencil"></i></a>
        <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $id ?>"><i class="bi bi-x-circle"></i></a>

        <!-- Awal Modal Edit -->
        <div class="modal fade text-wrap" id="modalEdit<?= $id ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="labelEdit<?= $id ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="labelEdit<?= $id ?>">Edit Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="judul<?= $id ?>" class="form-label">Judul</label>
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <input type="text" class="form-control" id="judul<?= $id ?>" name="judul" value="<?= htmlspecialchars($row["judul"]) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="isi<?= $id ?>" class="form-label">Isi</label>
                                <textarea class="form-control" id="isi<?= $id ?>" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="gambar<?= $id ?>" class="form-label">Ganti Gambar</label>
                                <input type="file" class="form-control" id="gambar<?= $id ?>" name="gambar">
                            </div>
                            <?php if ($ada_gambar) { ?>
                                <div class="mb-3">
                                    <div class="form-label">Gambar Lama</div>
                                    <img src="<?= $src ?>" class="img-fluid rounded" alt="Gambar Artikel">
                                </div>
                            <?php } ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit -->

        <!-- Awal Modal Hapus -->
        <div class="modal fade text-wrap" id="modalHapus<?= $id ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="labelHapus<?= $id ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="labelHapus<?= $id ?>">Konfirmasi Hapus Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="">
                        <div class="modal-body">
                            Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"]) ?></strong>"?
                            <input type="hidden" name="id" value="<?= $id ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                            <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Hapus -->
    </td>
</tr>
<?php
}

$stmt->close();
$conn->close();
?>
