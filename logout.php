<?php
//lanjutkan session yang ada, lalu hancurkan supaya username di $_SESSION hilang
session_start();
session_destroy();
//kembali ke halaman login
header("location:login.php");
exit;
?>
