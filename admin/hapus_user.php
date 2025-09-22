<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit();
}
require_once '../config.php';

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id_user = (int)$_GET['id'];

    // PENTING: Mencegah admin menghapus akunnya sendiri
    if ($id_user == $_SESSION['user_id']) {
        // Jika admin mencoba hapus diri sendiri, langsung kembalikan.
        // Anda bisa menambahkan notifikasi error jika mau.
        header("Location: daftar_pengguna.php");
        exit();
    }

    // Ambil data user untuk dicek rolenya
    $q_user = mysqli_query($koneksi, "SELECT role FROM users WHERE id_user = $id_user");
    $user_data = mysqli_fetch_assoc($q_user);

    // Mulai transaksi untuk memastikan semua query berhasil
    mysqli_begin_transaction($koneksi);

    try {
        // Jika yang dihapus adalah 'pegawai', hapus juga dari tabel pegawai
        if ($user_data && $user_data['role'] == 'pegawai') {
            $query_pegawai = "DELETE FROM pegawai WHERE id_pegawai = $id_user";
            mysqli_query($koneksi, $query_pegawai);
        }

        // Hapus dari tabel users
        $query_users = "DELETE FROM users WHERE id_user = $id_user";
        if (!mysqli_query($koneksi, $query_users)) {
            throw new Exception(mysqli_error($koneksi));
        }

        // Jika semua berhasil, commit transaksi
        mysqli_commit($koneksi);

    } catch (Exception $e) {
        // Jika ada error di salah satu query, batalkan semua perubahan
        mysqli_rollback($koneksi);
        // Bisa ditambahkan log error di sini
        // die("Gagal menghapus data: " . $e->getMessage());
    }
}

// Kembalikan ke halaman daftar pengguna setelah selesai
header("Location: daftar_pengguna.php");
exit();
?>