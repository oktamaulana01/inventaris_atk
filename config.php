<?php
// Pengaturan zona waktu
date_default_timezone_set('Asia/Makassar');

// Detail koneksi database
$host = 'localhost'; // atau sesuaikan dengan host Anda
$user = 'root';      // username database Anda
$pass = '';          // password database Anda
$db   = 'inventaris_atk'; // nama database Anda

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk format tanggal ke format Indonesia
function format_tanggal_indonesia($timestamp) {
    // Daftar nama hari dan bulan dalam bahasa Indonesia
    $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    
    $ts = strtotime($timestamp);
    $hari_en = date('l', $ts);
    
    // Konversi hari
    switch($hari_en) {
        case 'Sunday': $hari_id = 'Minggu'; break;
        case 'Monday': $hari_id = 'Senin'; break;
        case 'Tuesday': $hari_id = 'Selasa'; break;
        case 'Wednesday': $hari_id = 'Rabu'; break;
        case 'Thursday': $hari_id = 'Kamis'; break;
        case 'Friday': $hari_id = 'Jumat'; break;
        case 'Saturday': $hari_id = 'Sabtu'; break;
    }

    return $hari_id . ', ' . date('d', $ts) . ' ' . $bulan[date('n', $ts)] . ' ' . date('Y', $ts);
}
?>