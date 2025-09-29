<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id_permintaan = (int)$_GET['id'];

    // Buat query untuk menghapus permintaan berdasarkan ID
    $query = "DELETE FROM permintaan WHERE id_permintaan = $id_permintaan";

    // Eksekusi query
    mysqli_query($koneksi, $query);
}

// Kembalikan ke halaman daftar permintaan setelah selesai
header("Location: permintaan_barang.php");
exit();
?>