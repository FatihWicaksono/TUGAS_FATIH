<?php 
include 'header.php'; 
include 'connect.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM mahasiswa WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='list_book.php';</script>";
    exit();
}
?>

<main class="container">
    <h2>Detail Informasi Mahasiswa</h2>
    
    <div class="form-card">
        <p><strong>NIM:</strong> <?= htmlspecialchars($data['nim']); ?></p>
        <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($data['nama']); ?></p>
        <p><strong>Angkatan:</strong> <?= htmlspecialchars($data['angkatan']); ?></p>
        <p><strong>Total SKS Lulus:</strong> <?= htmlspecialchars($data['sks']); ?></p>
        <p><strong>Status Keaktifan:</strong> <?= htmlspecialchars($data['status']); ?></p>
        <br>
        <a href="list_book.php" class="btn-secondary">Kembali</a>
    </div>
</main>

<?php include 'footer.php'; ?>