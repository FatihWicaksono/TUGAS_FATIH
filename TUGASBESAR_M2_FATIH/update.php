<?php
include 'connect.php';

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $nim      = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = $_POST['angkatan'];
    $sks      = $_POST['sks'];
    $status   = $_POST['status'];

    $query = "UPDATE mahasiswa SET 
                nim = '$nim',
                nama = '$nama',
                angkatan = '$angkatan',
                sks = '$sks',
                status = '$status'
              WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='list_book.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
} else {
    header('Location: list_book.php');
}
?>