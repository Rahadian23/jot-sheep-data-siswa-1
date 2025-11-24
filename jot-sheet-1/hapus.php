<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: index.php?page=tampil');
    exit;
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php?page=tampil');
exit;
?>
