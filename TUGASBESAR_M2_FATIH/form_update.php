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
    <h2>Edit Data Mahasiswa TA</h2>
    
    <form class="form-card" action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="form-group">
            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
            <input type="text" name="nim" id="nim" value="<?= htmlspecialchars($data['nim']); ?>" required>
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="angkatan">Angkatan</label>
            <input type="number" name="angkatan" id="angkatan" value="<?= htmlspecialchars($data['angkatan']); ?>" required>
        </div>

        <div class="form-group">
            <label for="sks">Total SKS Lulus</label>
            <input type="number" name="sks" id="sks" value="<?= htmlspecialchars($data['sks']); ?>" required>
        </div>

        <div class="form-group">
            <label for="status">Status Keaktifan</label>
            <select name="status" id="status">
                <option value="Aktif TA" <?= $data['status'] == 'Aktif TA' ? 'selected' : ''; ?>>Aktif TA</option>
                <option value="Seminar" <?= $data['status'] == 'Seminar' ? 'selected' : ''; ?>>Persiapan Seminar</option>
                <option value="Sidang" <?= $data['status'] == 'Sidang' ? 'selected' : ''; ?>>Siap Sidang</option>
                <option value="Cuti" <?= $data['status'] == 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">Update Data</button>
            <a href="list_book.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</main>

<?php include 'footer.php'; ?>