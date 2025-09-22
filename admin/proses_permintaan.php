<?php
require_once '../config.php';

// Cek apakah ada parameter ID dan Aksi
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id_permintaan = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == 'setujui') {
        // --- LOGIKA PERSETUJUAN ---

        // 1. Ambil detail permintaan (id_barang dan jumlah_diminta)
        $q_permintaan = mysqli_query($koneksi, "SELECT id_barang, jumlah_diminta FROM permintaan WHERE id_permintaan = $id_permintaan AND status = 'Pending'");
        
        if (mysqli_num_rows($q_permintaan) > 0) {
            $permintaan = mysqli_fetch_assoc($q_permintaan);
            $id_barang = $permintaan['id_barang'];
            $jumlah_diminta = $permintaan['jumlah_diminta'];

            // 2. Cek stok barang saat ini
            $q_barang = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang = $id_barang");
            $barang = mysqli_fetch_assoc($q_barang);
            $stok_sekarang = $barang['stok'];

            // 3. Pastikan stok mencukupi
            if ($stok_sekarang >= $jumlah_diminta) {
                // Mulai transaksi untuk memastikan kedua query berhasil
                mysqli_begin_transaction($koneksi);

                // 4. Kurangi stok barang
                $stok_baru = $stok_sekarang - $jumlah_diminta;
                $q_update_stok = mysqli_query($koneksi, "UPDATE barang SET stok = $stok_baru WHERE id_barang = $id_barang");

                // 5. Ubah status permintaan menjadi "Disetujui"
                $q_update_permintaan = mysqli_query($koneksi, "UPDATE permintaan SET status = 'Disetujui', tanggal_diproses = NOW() WHERE id_permintaan = $id_permintaan");

                if ($q_update_stok && $q_update_permintaan) {
                    // Jika keduanya berhasil, commit transaksi
                    mysqli_commit($koneksi);

                    // --- KODE BARU DIMASUKKAN DI SINI ---
                    $keterangan_log = "Permintaan disetujui";
                    mysqli_query($koneksi, "INSERT INTO log_stok (id_barang, jumlah, tipe, keterangan) VALUES ($id_barang, $jumlah_diminta, 'Keluar', '$keterangan_log')");
                    // --- BATAS KODE TAMBAHAN ---

                } else {
                    // Jika salah satu gagal, batalkan semua perubahan
                    mysqli_rollback($koneksi);
                }
            } else {
                // Jika stok tidak cukup, tolak otomatis (opsional) atau beri pesan
                // Untuk simple, kita tolak saja
                mysqli_query($koneksi, "UPDATE permintaan SET status = 'Ditolak', tanggal_diproses = NOW() WHERE id_permintaan = $id_permintaan");
            }
        }
    } elseif ($action == 'tolak') {
        // --- LOGIKA PENOLAKAN ---
        // Cukup ubah status permintaan menjadi "Ditolak"
        mysqli_query($koneksi, "UPDATE permintaan SET status = 'Ditolak', tanggal_diproses = NOW() WHERE id_permintaan = $id_permintaan");
    }
}

// Setelah semua proses selesai, kembalikan ke halaman permintaan barang
header("Location: permintaan_barang.php");
exit();
?>