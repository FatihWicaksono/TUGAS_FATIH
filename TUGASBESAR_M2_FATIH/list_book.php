<?php 
include 'header.php'; 
include 'connect.php'; 

$query = "SELECT * FROM mahasiswa ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<main class="container">
    <div class="content-header">
        <h2>Daftar Mahasiswa Peserta TA</h2>
        <a href="form_create.php" class="btn-primary">+ Tambah Data</a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Angkatan</th>
                <th>SKS Lulus</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($result) > 0) :
                while ($row = mysqli_fetch_assoc($result)) :
                    $badgeClass = ($row['status'] == 'Cuti') ? 'inactive' : 'active';
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nim']); ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['angkatan']); ?></td>
                    <td><?= htmlspecialchars($row['sks']); ?></td>
                    <td><span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
                    <td>
                        <a href="detail.php?id=<?= $row['id']; ?>" class="btn-secondary" style="padding: 4px 8px; font-size: 12px;">Detail</a>
                        <a href="form_update.php?id=<?= $row['id']; ?>" class="btn-primary" style="padding: 4px 8px; font-size: 12px; background-color: #f39c12;">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" class="btn-secondary" style="padding: 4px 8px; font-size: 12px; background-color: #e74c3c; color: white;" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                endwhile;
            else :
            ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data mahasiswa.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include 'footer.php'; ?>