<?php include 'header.php'; ?>

<main class="container">
    <h2>Formulir Registrasi Mahasiswa TA</h2>
    
    <form class="form-card" action="create.php" method="POST">
        <div class="form-group">
            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
            <input type="text" name="nim" id="nim" placeholder="Contoh: 102022500248" required>
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" placeholder="Masukkan nama mahasiswa" required>
        </div>

        <div class="form-group">
            <label for="angkatan">Angkatan</label>
            <input type="number" name="angkatan" id="angkatan" placeholder="Contoh: 2023" required>
        </div>

        <div class="form-group">
            <label for="sks">Total SKS Lulus</label>
            <input type="number" name="sks" id="sks" placeholder="Contoh: 140" required>
        </div>

        <div class="form-group">
            <label for="status">Status Keaktifan</label>
            <select name="status" id="status">
                <option value="Aktif TA">Aktif TA</option>
                <option value="Seminar">Persiapan Seminar</option>
                <option value="Sidang">Siap Sidang</option>
                <option value="Cuti">Cuti</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="submit" class="btn-primary">Simpan Data</button>
            <a href="list_book.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</main>

<?php include 'footer.php'; ?>