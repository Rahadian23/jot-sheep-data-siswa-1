<div class="container mt-4">
<div class="d-flex justify-content-between align-items-center mb-3">
	<h2>Daftar Siswa</h2>
	<a class="btn btn-primary" href="index.php?page=tambah">Tambah Data Siswa</a>
</div>

<div class="table-responsive">
	<table class="table table-striped table-bordered">
		<thead class="table-primary">
			<tr>
				<th style="width:60px;">No</th>
				<th>Nama</th>
				<th>Kelas</th>
				<th>Jurusan</th>
				<th style="width:160px;">Aksi</th>
			</tr>
		</thead>
		<tbody>
<?php
$no = 1;
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$id = (int)$row['id'];
		echo "<tr>";
		echo "<td>{$no}</td>";
		echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
		echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
		echo "<td>" . htmlspecialchars($row['jurusan']) . "</td>";
		echo "<td>";
		echo "<a class=\"btn btn-sm btn-warning me-1\" href=\"index.php?page=edit&id={$id}\">Edit</a>";
		echo "<a class=\"btn btn-sm btn-danger\" href=\"index.php?page=hapus&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>";
		echo "</td>";
		echo "</tr>";
		$no++;
}
?>
		</tbody>
	</table>
</div>