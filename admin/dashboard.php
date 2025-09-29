<?php
session_start();
// Lindungi halaman, hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); 
    exit();
}

// Panggil file koneksi
require_once '../config.php';

// --- BAGIAN PENGAMBILAN DATA (LOGIC) ---

// Ambil data admin untuk sidebar
$id_admin_login = $_SESSION['user_id'];
$query_admin = "SELECT foto FROM pegawai WHERE id_pegawai = $id_admin_login";
$result_admin = mysqli_query($koneksi, $query_admin);
$admin_data = mysqli_fetch_assoc($result_admin);

// 1. Total Barang
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_barang) AS total FROM barang"))['total'] ?? 0;

// 2. Permintaan Pending (untuk notifikasi dan kartu)
$permintaan_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE status = 'Pending'"))['total'] ?? 0;

// 3. Stok Menipis
$stok_menipis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_barang) AS total FROM barang WHERE stok <= stok_minimal"))['total'] ?? 0;

// 4. Transaksi Hari Ini
$today = date('Y-m-d');
$transaksi_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_log) AS total FROM log_stok WHERE DATE(tanggal_log) = '$today'"))['total'] ?? 0;

// 5. Data untuk panel "Peringatan Stok Menipis"
$list_stok_menipis = mysqli_query($koneksi, "SELECT nama_barang, stok, satuan FROM barang WHERE stok <= stok_minimal");

// 6. Data untuk panel "Permintaan Terbaru"
$list_permintaan_terbaru = mysqli_query($koneksi, "SELECT p.*, pg.nama_pegawai 
                                                  FROM permintaan p 
                                                  JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai 
                                                  ORDER BY p.tanggal_permintaan DESC LIMIT 10");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen flex flex-col">
            <div class="p-6 flex items-center space-x-4">
                <div class="bg-blue-600 p-2 rounded-lg"><i class="fas fa-box-archive fa-lg text-white"></i></div>
                <div>
                    <h1 class="text-lg font-bold text-gray-800">Inventaris ATK</h1>
                    <p class="text-sm text-gray-500">Management System</p>
                </div>
            </div>
            <div class="px-6 py-4">
                <a href="profil_admin.php" class="block bg-gradient-to-br from-blue-50 to-indigo-100 p-4 rounded-lg hover:shadow-lg transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                            <?php if (!empty($admin_data['foto'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($admin_data['foto']); ?>" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                            <?php else: ?>
                                <i class="fas fa-user-shield text-2xl text-gray-500"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></p>
                            <p class="text-sm text-gray-500 capitalize"><?php echo htmlspecialchars($_SESSION['role']); ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <nav class="mt-2 flex-grow">
                <a href="dashboard.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i><span class="font-semibold">Dashboard</span>
                </a>
                <a href="manajemen_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-boxes-stacked w-6 text-center"></i><span class="font-semibold">Manajemen Barang</span>
                </a>
                <a href="daftar_pengguna.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-users w-6 text-center"></i><span class="font-semibold">Daftar Pengguna</span>
                </a>
                <a href="permintaan_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-file-alt w-6 text-center"></i><span class="font-semibold">Permintaan Barang</span>
                </a>
                <a href="laporan.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-chart-line w-6 text-center"></i><span class="font-semibold">Laporan</span>
                </a>
                 <a href="profil_admin.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-user-cog w-6 text-center"></i><span class="font-semibold">Profil Saya</span>
                </a>
            </nav>
            <div class="p-6">
                <a href="../logout.php" class="flex items-center justify-center space-x-3 py-3 px-6 text-red-500 border border-red-200 rounded-lg hover:bg-red-500 hover:text-white transition">
                    <i class="fas fa-sign-out-alt"></i><span class="font-semibold">Logout</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold">Dashboard</h1>
                    <p class="text-gray-600">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! Berikut ringkasan sistem hari ini.</p>
                </div>
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <a href="permintaan_barang.php" class="text-gray-500 hover:text-blue-600" title="Lihat Permintaan Pending">
                            <i class="fas fa-bell text-2xl"></i>
                        </a>
                        <?php if ($permintaan_pending > 0): ?>
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center border-2 border-white">
                                <?php echo $permintaan_pending; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="text-gray-600 font-semibold text-right">
                        <span><?php echo format_tanggal_indonesia(date('Y-m-d')); ?></span>
                    </div>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Total Barang</h3>
                        <p class="text-3xl font-bold"><?php echo $total_barang; ?></p>
                        <span class="text-sm text-gray-400">Item terdaftar</span>
                    </div>
                    <div class="bg-blue-500 text-white p-4 rounded-lg">
                        <i class="fas fa-box-archive text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Permintaan Pending</h3>
                        <p class="text-3xl font-bold"><?php echo $permintaan_pending; ?></p>
                        <span class="text-sm text-gray-400">Menunggu persetujuan</span>
                    </div>
                    <div class="bg-orange-500 text-white p-4 rounded-lg">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Stok Menipis</h3>
                        <p class="text-3xl font-bold text-red-500"><?php echo $stok_menipis; ?></p>
                        <span class="text-sm text-gray-400">Perlu restok</span>
                    </div>
                    <div class="bg-red-500 text-white p-4 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Transaksi Hari Ini</h3>
                        <p class="text-3xl font-bold text-green-500"><?php echo $transaksi_hari_ini; ?></p>
                        <span class="text-sm text-gray-400">Aktivitas harian</span>
                    </div>
                    <div class="bg-green-500 text-white p-4 rounded-lg">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4 flex items-center gap-2"><i class="fas fa-exclamation-triangle text-red-500"></i>Peringatan Stok Menipis</h3>
                    <div class="max-h-72 overflow-y-auto">
                        <?php if (mysqli_num_rows($list_stok_menipis) > 0) : ?>
                            <ul>
                                <?php while ($item = mysqli_fetch_assoc($list_stok_menipis)) : ?>
                                    <li class="border-b py-2 flex justify-between pr-2">
                                        <span><?php echo htmlspecialchars($item['nama_barang']); ?></span>
                                        <span class="font-bold text-red-500">Sisa <?php echo $item['stok'] . ' ' . $item['satuan']; ?></span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else : ?>
                            <div class="flex flex-col items-center justify-center py-10 text-green-500">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <p class="font-semibold text-gray-600">Semua stok dalam kondisi baik</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4 flex items-center gap-2"><i class="fas fa-clock text-blue-500"></i>Permintaan Terbaru</h3>
                    <div class="max-h-72 overflow-y-auto">
                        <?php if (mysqli_num_rows($list_permintaan_terbaru) > 0) : ?>
                            <?php while ($permintaan = mysqli_fetch_assoc($list_permintaan_terbaru)) : ?>
                                <div class="flex justify-between items-center border-b py-3 pr-2">
                                    <div>
                                        <p class="font-semibold"><?php echo $permintaan['jumlah_diminta']; ?> unit oleh <span class="text-blue-600"><?php echo htmlspecialchars($permintaan['nama_pegawai']); ?></span></p>
                                        <p class="text-sm text-gray-500"><?php echo date('d M Y, H:i', strtotime($permintaan['tanggal_permintaan'])); ?></p>
                                    </div>
                                    <?php
                                        $status = $permintaan['status'];
                                        $badge_color = 'bg-gray-400';
                                        if ($status == 'Disetujui') $badge_color = 'bg-green-500';
                                        if ($status == 'Pending') $badge_color = 'bg-yellow-500';
                                        if ($status == 'Ditolak') $badge_color = 'bg-red-500';
                                    ?>
                                    <span class="text-white text-xs font-semibold px-3 py-1 rounded-full <?php echo $badge_color; ?>"><?php echo htmlspecialchars($status); ?></span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-center py-10 text-gray-500">Belum ada permintaan terbaru.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div>
                 <h3 class="font-bold mb-4 text-lg flex items-center gap-2"><i class="fas fa-bolt text-gray-500"></i>Aksi Cepat Admin</h3>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                     <a href="tambah_barang.php" class="bg-white p-6 rounded-lg shadow-sm hover:shadow-lg transition flex flex-col items-center justify-center text-center border-b-4 border-blue-200 hover:border-blue-400">
                         <i class="fas fa-box-archive text-3xl text-blue-500 mb-3"></i>
                         <h4 class="font-bold text-gray-800">Tambah Barang</h4>
                         <p class="text-sm text-gray-500">Menambah item baru</p>
                     </a>
                     <a href="permintaan_barang.php" class="bg-white p-6 rounded-lg shadow-sm hover:shadow-lg transition flex flex-col items-center justify-center text-center border-b-4 border-green-200 hover:border-green-400">
                         <i class="fas fa-check-circle text-3xl text-green-500 mb-3"></i>
                         <h4 class="font-bold text-gray-800">Proses Permintaan</h4>
                         <p class="text-sm text-gray-500">Review & setujui</p>
                     </a>
                     <a href="laporan.php" class="bg-white p-6 rounded-lg shadow-sm hover:shadow-lg transition flex flex-col items-center justify-center text-center border-b-4 border-purple-200 hover:border-purple-400">
                         <i class="fas fa-chart-line text-3xl text-purple-500 mb-3"></i>
                         <h4 class="font-bold text-gray-800">Lihat Laporan</h4>
                         <p class="text-sm text-gray-500">Analisis data</p>
                     </a>
                 </div>
            </div>
        </main>
    </div>
</body>
</html>