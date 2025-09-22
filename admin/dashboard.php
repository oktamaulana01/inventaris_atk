<?php
// Mulai session (jika ada sistem login)
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); // Arahkan ke login.php
    exit();
}


// Panggil file koneksi
require_once '../config.php';

// --- BAGIAN PENGAMBILAN DATA (LOGIC) ---

// 1. Total Barang
$query_total_barang = mysqli_query($koneksi, "SELECT COUNT(id_barang) AS total FROM barang");
$data_total_barang = mysqli_fetch_assoc($query_total_barang);
$total_barang = $data_total_barang['total'];

// 2. Permintaan Pending
$query_permintaan_pending = mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE status = 'Pending'");
$data_permintaan_pending = mysqli_fetch_assoc($query_permintaan_pending);
$permintaan_pending = $data_permintaan_pending['total'];

// 3. Stok Menipis
$query_stok_menipis = mysqli_query($koneksi, "SELECT COUNT(id_barang) AS total FROM barang WHERE stok <= stok_minimal");
$data_stok_menipis = mysqli_fetch_assoc($query_stok_menipis);
$stok_menipis = $data_stok_menipis['total'];

// 4. Transaksi Hari Ini (yang statusnya disetujui/ditolak pada hari ini)
$today = date('Y-m-d');
$query_transaksi_hari_ini = mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE DATE(tanggal_diproses) = '$today'");
$data_transaksi_hari_ini = mysqli_fetch_assoc($query_transaksi_hari_ini);
$transaksi_hari_ini = $data_transaksi_hari_ini['total'];

// 5. Data untuk panel "Peringatan Stok Menipis"
$list_stok_menipis = mysqli_query($koneksi, "SELECT nama_barang, stok, satuan FROM barang WHERE stok <= stok_minimal");

// 6. Data untuk panel "Permintaan Terbaru" (limit 5 terbaru)
$list_permintaan_terbaru = mysqli_query($koneksi, "SELECT * FROM permintaan ORDER BY tanggal_permintaan DESC LIMIT 5");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventaris ATK</title>
    <link rel="stylesheet" href="path/to/your/style.css">
    <script src="https://cdn.tailwindcss.com"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">Dashboard</a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Manajemen Barang</a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Daftar Pengguna</a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Permintaan Barang</a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Laporan</a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </aside>

        <main class="flex-1 p-10">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold">Dashboard</h1>
                    <p class="text-gray-600">Selamat datang, Administrator! Berikut ringkasan sistem inventaris hari ini.</p>
                </div>
                <div class="text-gray-600">
                    <span><?php echo format_tanggal_indonesia(date('Y-m-d')); ?></span>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Barang</h3>
                    <p class="text-3xl font-bold"><?php echo $total_barang; ?></p>
                    <span class="text-sm text-gray-400">Item terdaftar</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Permintaan Pending</h3>
                    <p class="text-3xl font-bold"><?php echo $permintaan_pending; ?></p>
                    <span class="text-sm text-gray-400">Menunggu persetujuan</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Stok Menipis</h3>
                    <p class="text-3xl font-bold text-red-500"><?php echo $stok_menipis; ?></p>
                    <span class="text-sm text-gray-400">Perlu restok</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Transaksi Hari Ini</h3>
                    <p class="text-3xl font-bold text-green-500"><?php echo $transaksi_hari_ini; ?></p>
                    <span class="text-sm text-gray-400">Aktivitas harian</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4">Peringatan Stok Menipis</h3>
                    <?php if (mysqli_num_rows($list_stok_menipis) > 0) : ?>
                        <ul>
                            <?php while ($item = mysqli_fetch_assoc($list_stok_menipis)) : ?>
                                <li class="border-b py-2 flex justify-between">
                                    <span><?php echo htmlspecialchars($item['nama_barang']); ?></span>
                                    <span class="font-bold text-red-500">Sisa <?php echo $item['stok'] . ' ' . $item['satuan']; ?></span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else : ?>
                        <div class="text-center text-gray-500 py-4">
                            <p>✅ Semua stok dalam kondisi baik</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4">Permintaan Terbaru</h3>
                    <div class="max-h-72 overflow-y-auto">
                     <?php while ($permintaan = mysqli_fetch_assoc($list_permintaan_terbaru)) : ?>
                        <div class="flex justify-between items-center border-b py-3">
                            <div>
                                <p class="font-semibold"><?php echo $permintaan['jumlah_diminta']; ?> unit diminta</p>
                                <p class="text-sm text-gray-500"><?php echo date('d Sep Y, H:i', strtotime($permintaan['tanggal_permintaan'])); ?></p>
                            </div>
                            <?php
                                // Logika untuk warna badge status
                                $badge_color = 'bg-gray-400'; // Default
                                if ($permintaan['status'] == 'Disetujui') $badge_color = 'bg-green-500';
                                if ($permintaan['status'] == 'Pending') $badge_color = 'bg-yellow-500';
                                if ($permintaan['status'] == 'Ditolak') $badge_color = 'bg-red-500';
                            ?>
                            <span class="text-white text-xs font-semibold px-3 py-1 rounded-full <?php echo $badge_color; ?>">
                                <?php echo htmlspecialchars($permintaan['status']); ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            </div>
            <div>
                 <h3 class="font-bold mb-4 text-lg">Aksi Cepat Admin</h3>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                     <a href="tambah_barang.php" class="bg-white p-6 rounded-lg shadow text-center hover:bg-gray-50 transition">
                         <h4 class="font-bold">Tambah Barang</h4>
                         <p class="text-sm text-gray-500">Menambah item baru</p>
                     </a>
                     <a href="proses_permintaan.php" class="bg-white p-6 rounded-lg shadow text-center hover:bg-gray-50 transition">
                         <h4 class="font-bold">Proses Permintaan</h4>
                         <p class="text-sm text-gray-500">Review & setujui</p>
                     </a>
                     <a href="laporan.php" class="bg-white p-6 rounded-lg shadow text-center hover:bg-gray-50 transition">
                         <h4 class="font-bold">Lihat Laporan</h4>
                         <p class="text-sm text-gray-500">Analisis data</p>
                     </a>
                 </div>
            </div>
        </main>
    </div>

</body>
</html>