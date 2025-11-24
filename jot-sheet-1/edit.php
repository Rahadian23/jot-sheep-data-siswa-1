<div class="container mt-4">
<div class="card">
    <div class="card-header">Edit Data Siswa</div>
    <div class="card-body">
        <?php
        if (!isset($_GET['id'])) {
            echo "<div class='alert alert-danger'>ID tidak diberikan.</div>";
            echo '<a class="btn btn-secondary" href="index.php?page=tampil">Kembali</a>';
            exit;
        }
        $id = (int)$_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'] ?? '';
            $kelas = $_POST['kelas'] ?? '';
            $jurusan = $_POST['jurusan'] ?? '';
            $stmt = $pdo->prepare("UPDATE siswa SET nama = ?, kelas = ?, jurusan = ? WHERE id = ?");
            $stmt->execute([$nama, $kelas, $jurusan, $id]);
            header('Location: index.php?page=tampil');
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo "<div class='alert alert-warning'>Data tidak ditemukan.</div>";
            echo '<a class="btn btn-secondary" href="index.php?page=tampil">Kembali</a>';
            exit;
        }
        ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required value="<?php echo htmlspecialchars($row['nama']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" required value="<?php echo htmlspecialchars($row['kelas']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" required value="<?php echo htmlspecialchars($row['jurusan']); ?>">
            </div>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a class="btn btn-secondary ms-2" href="index.php?page=tampil">Batal</a>
        </form>
    </div>
</div>
