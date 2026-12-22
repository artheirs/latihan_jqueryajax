<?php
// cek detail file yang diupload, lalu pindahkan ke folder img/
function upload_foto($File)
{
    $uploadOk = 1;
    $hasil = array();
    $message = '';

    // properti file
    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];

    // jenis file dilihat dari ekstensinya
    $FileExt = explode('.', $FileName);
    $FileExt = strtolower(end($FileExt));

    $Allowed = array('jpg', 'png', 'gif', 'jpeg');

    // ukuran maksimal 500 KB
    if ($FileSize > 500000) {
        $message .= "Sorry, your file is too large, max 500KB. ";
        $uploadOk = 0;
    }

    // ekstensi harus gambar, dan isinya juga benar-benar gambar
    if (!in_array($FileExt, $Allowed) || $TmpLocation == '' || getimagesize($TmpLocation) === false) {
        $message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $message .= "Sorry, your file was not uploaded. ";
        $hasil['status'] = false;
    } else {
        // nama baru dari tanggal dan waktu supaya file lama tidak tertimpa
        $NewName = date("YmdHis") . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $message .= $NewName;
            $hasil['status'] = true;
        } else {
            $message .= "Sorry, there was an error uploading your file. ";
            $hasil['status'] = false;
        }
    }

    $hasil['message'] = $message;
    return $hasil;
}
?>
