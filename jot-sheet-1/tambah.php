<div class="container mt-4">
<div class="card">
	<div class="card-header">Form Tambah Data Siswa</div>
	<div class="card-body">
		<?php
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$nama = $_POST['nama'] ?? '';
			$kelas = $_POST['kelas'] ?? '';
			$jurusan = $_POST['jurusan'] ?? '';
			$query = $pdo->prepare("INSERT INTO siswa (nama, kelas, jurusan) VALUES (?, ?, ?)");
			$query->execute([$nama, $kelas, $jurusan]);
			header('Location: index.php?page=tampil');
			exit;
		}
		?>

		<form method="POST">
			<div class="mb-3">
				<label class="form-label">Nama</label>
				<input type="text" name="nama" class="form-control" required>
			</div>
			<div class="mb-3">
				<label class="form-label">Kelas</label>
				<input type="text" name="kelas" class="form-control" required>
			</div>
			<div class="mb-3">
				<label class="form-label">Jurusan</label>
				<input type="text" name="jurusan" class="form-control" required>
			</div>
			<button type="submit" class="btn btn-success">Simpan</button>
			<a class="btn btn-secondary ms-2" href="index.php?page=tampil">Batal</a>
		</form>
	</div>
</div>
