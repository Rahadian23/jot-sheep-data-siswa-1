<?php
include 'koneksi.php';
include 'resource.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'tampil';

switch ($page) {
    case 'tampil':
        include 'tampil.php';
        break;
    case 'tambah':
        include 'tambah.php';
        break;
    case 'edit':
        include 'edit.php';
        break;
    case 'hapus':
        include 'hapus.php';
        break;
    default:
        echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        break;
}
