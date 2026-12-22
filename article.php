<?php
// hanya boleh dipanggil lewat admin.php oleh user yang sudah login
if (!isset($_SESSION['username'])) {
    exit;
}
?>
<div class="container">
    <div class="row mb-2 mt-3 g-2">
        <div class="col-md-6">
            <!-- Button tambah data -->
            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Article
            </button>
        </div>
        <div class="col-md-6">
            <!-- Search box -->
            <div class="input-group">
                <input type="text" id="search" class="form-control" placeholder="Ketikkan minimal 3 karakter untuk pencarian.." aria-label="Cari artikel">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-25">Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <!-- isi tabel dikirim article_search.php lewat AJAX -->
                <tbody id="result"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Awal Modal Tambah -->
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="judulBaru" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judulBaru" name="judul" placeholder="Tuliskan Judul Artikel" required>
                    </div>
                    <div class="mb-3">
                        <label for="isiBaru" class="form-label">Isi</label>
                        <textarea class="form-control" id="isiBaru" name="isi" placeholder="Tuliskan Isi Artikel" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambarBaru" class="form-label">Gambar (maks. 500 KB)</label>
                        <input type="file" class="form-control" id="gambarBaru" name="gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Akhir Modal Tambah -->

<script>
    // kirim keyword ke article_search.php, hasilnya masuk ke <tbody id="result">
    function loadData(keyword = '') {
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: {
                keyword: keyword
            },
            success: function (data) {
                $("#result").html(data);
            }
        });
    }

    // panggil saat halaman article pertama dibuka (tampilkan semua data)
    loadData();

    // event pencarian: request baru dikirim kalau minimal 3 karakter, atau kotak dikosongkan
    $("#search").on("keyup", function () {
        let keyword = $(this).val();
        if (keyword.length >= 3 || keyword.length === 0) {
            loadData(keyword);
        }
    });
</script>

<?php
include "upload_foto.php";

//nama file gambar milik sebuah article, diambil dari database (bukan dari form)
function gambar_article($conn, $id)
{
    $stmt = $conn->prepare("SELECT gambar FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row['gambar'] ?? '';
}

function hapus_gambar($nama)
{
    if ($nama != '' && is_file("img/" . basename($nama))) {
        unlink("img/" . basename($nama));
    }
}

function selesai($pesan)
{
    echo "<script>
        alert('" . $pesan . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}

//jika tombol simpan diklik (tambah atau edit)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    //jika ada file baru yang dikirim
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);

        if ($cek_upload['status']) {
            //message berisi nama file gambar
            $gambar = $cek_upload['message'];
        } else {
            //message berisi pesan error
            selesai($cek_upload['message']);
        }
    }

    //jika ada id berarti edit, jika tidak berarti tambah data baru
    if (isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $gambar_lama = gambar_article($conn, $id);

        if ($nama_gambar == '') {
            $gambar = $gambar_lama;
        } else {
            hapus_gambar($gambar_lama);
        }

        $stmt = $conn->prepare("UPDATE article
                                SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ?
                                WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul,isi,gambar,tanggal,username)
                                VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    }

    selesai($stmt->execute() ? 'Simpan data sukses' : 'Simpan data gagal');
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = gambar_article($conn, $id);

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        hapus_gambar($gambar);
    }

    selesai($hapus ? 'Hapus data sukses' : 'Hapus data gagal');
}
?>
