<?php
//konfigurasi koneksi website ke database (XAMPP: user root, tanpa password)
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "webdailyjournal";

//membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

//cek koneksi, kalau gagal tampilkan teks Connection failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//echo "Connected successfully"; //ditutup supaya tidak mengganggu tampilan
?>
