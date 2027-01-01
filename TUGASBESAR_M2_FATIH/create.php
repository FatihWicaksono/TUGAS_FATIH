<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $nim      = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = $_POST['angkatan'];
    $sks      = $_POST['sks'];
    $status   = $_POST['status'];

    $query = "INSERT INTO mahasiswa (nim, nama, angkatan, sks, status) 
              VALUES ('$nim', '$nama', '$angkatan', '$sks', '$status')";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='list_book.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    header('Location: form_create.php');
}
?>