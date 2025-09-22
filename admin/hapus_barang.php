<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

if (isset($_GET['id'])) {
    $id_barang = (int)$_GET['id'];

    // Mulai transaksi database
    mysqli_begin_transaction($koneksi);

    try {
        // 1. Ambil nama file gambar sebelum dihapus dari database
        $q_gambar = mysqli_query($koneksi, "SELECT gambar_barang FROM barang WHERE id_barang = $id_barang");
        $data_gambar = mysqli_fetch_assoc($q_gambar);
        $nama_file_gambar = $data_gambar['gambar_barang'] ?? null;

        // 2. Hapus riwayat dari tabel log_stok
        $query1 = "DELETE FROM log_stok WHERE id_barang = $id_barang";
        if (!mysqli_query($koneksi, $query1)) {
            throw new Exception("Gagal menghapus riwayat stok.");
        }

        // 3. Hapus riwayat dari tabel permintaan
        $query2 = "DELETE FROM permintaan WHERE id_barang = $id_barang";
        if (!mysqli_query($koneksi, $query2)) {
            throw new Exception("Gagal menghapus riwayat permintaan.");
        }

        // 4. Hapus data barang utama dari tabel barang
        $query3 = "DELETE FROM barang WHERE id_barang = $id_barang";
        if (!mysqli_query($koneksi, $query3)) {
            throw new Exception("Gagal menghapus data barang utama.");
        }

        // Jika semua query berhasil, commit transaksi
        mysqli_commit($koneksi);

        // 5. Hapus file gambar dari folder 'uploads' jika ada
        if ($nama_file_gambar && file_exists("../uploads/" . $nama_file_gambar)) {
            unlink("../uploads/" . $nama_file_gambar);
        }

    } catch (Exception $e) {
        // Jika ada satu saja query yang gagal, batalkan semua perubahan
        mysqli_rollback($koneksi);
        // Tampilkan pesan error (opsional, untuk debugging)
        // die("Error saat menghapus data: " . $e->getMessage());
    }
}

// Kembalikan ke halaman manajemen barang
header("Location: manajemen_barang.php");
exit();
?>