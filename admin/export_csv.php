<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

// Ambil filter tanggal dari URL, gunakan default jika tidak ada
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-d', strtotime('-30 days'));
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');
$tanggal_akhir_query = $tanggal_akhir . ' 23:59:59';

// Siapkan nama file untuk diunduh
$filename = "Laporan_Transaksi_" . $tanggal_mulai . "_sampai_" . $tanggal_akhir . ".csv";

// Query untuk mengambil detail transaksi (sama seperti di halaman laporan)
$query_detail = "SELECT 
                    ls.tanggal_log, 
                    b.nama_barang, 
                    ls.tipe, 
                    ls.jumlah, 
                    ls.keterangan 
                 FROM log_stok ls 
                 LEFT JOIN barang b ON ls.id_barang = b.id_barang
                 WHERE ls.tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'
                 ORDER BY ls.tanggal_log DESC";
$result = mysqli_query($koneksi, $query_detail);

// Set header HTTP agar browser mengunduh file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '";');

// Buka output stream PHP
$output = fopen('php://output', 'w');

// Tulis baris header CSV
fputcsv($output, array('Tanggal', 'Nama Barang', 'Tipe', 'Jumlah', 'Keterangan'));

// Tulis setiap baris data dari database ke file CSV
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Ambil hanya nilainya saja untuk ditulis ke CSV
        $csv_row = [
            $row['tanggal_log'],
            $row['nama_barang'],
            $row['tipe'],
            $row['jumlah'],
            $row['keterangan']
        ];
        fputcsv($output, $csv_row);
    }
}

// Tutup output stream
fclose($output);
exit();
?>