<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

// Ambil data admin untuk sidebar
$id_admin_login = $_SESSION['user_id'];
$query_admin = "SELECT foto FROM pegawai WHERE id_pegawai = $id_admin_login";
$result_admin = mysqli_query($koneksi, $query_admin);
$admin_data = mysqli_fetch_assoc($result_admin);

// --- LOGIKA FILTER TANGGAL ---
$tanggal_mulai = date('Y-m-d', strtotime('-30 days'));
$tanggal_akhir = date('Y-m-d');

if (isset($_GET['tanggal_mulai']) && !empty($_GET['tanggal_mulai'])) {
    $tanggal_mulai = $_GET['tanggal_mulai'];
}
if (isset($_GET['tanggal_akhir']) && !empty($_GET['tanggal_akhir'])) {
    $tanggal_akhir = $_GET['tanggal_akhir'];
}
$tanggal_akhir_query = $tanggal_akhir . ' 23:59:59';

// --- QUERY UNTUK SEMUA DATA LAPORAN ---
$query_masuk = "SELECT SUM(jumlah) AS total FROM log_stok WHERE tipe = 'Masuk' AND tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'";
$total_masuk = mysqli_fetch_assoc(mysqli_query($koneksi, $query_masuk))['total'] ?? 0;

$query_keluar = "SELECT SUM(jumlah) AS total FROM log_stok WHERE tipe = 'Keluar' AND tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'";
$total_keluar = mysqli_fetch_assoc(mysqli_query($koneksi, $query_keluar))['total'] ?? 0;

$query_transaksi = "SELECT COUNT(id_log) AS total FROM log_stok WHERE tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'";
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, $query_transaksi))['total'] ?? 0;

$net_movement = $total_masuk - $total_keluar;

$query_top_barang = "SELECT b.nama_barang, SUM(ls.jumlah) AS total_digunakan 
                     FROM log_stok ls 
                     JOIN barang b ON ls.id_barang = b.id_barang 
                     WHERE ls.tipe = 'Keluar' AND ls.tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'
                     GROUP BY ls.id_barang 
                     ORDER BY total_digunakan DESC 
                     LIMIT 5";
$result_top_barang = mysqli_query($koneksi, $query_top_barang);

$query_detail = "SELECT ls.tanggal_log, b.nama_barang, ls.tipe, ls.jumlah, ls.keterangan 
                 FROM log_stok ls 
                 LEFT JOIN barang b ON ls.id_barang = b.id_barang
                 WHERE ls.tanggal_log BETWEEN '$tanggal_mulai' AND '$tanggal_akhir_query'
                 ORDER BY ls.tanggal_log DESC";
$result_detail = mysqli_query($koneksi, $query_detail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analisis - Inventaris ATK</title>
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
                <a href="dashboard.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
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
                <a href="laporan.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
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
            <header class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-2xl font-bold">Laporan & Analisis</h1>
                    <p class="text-gray-600">Ringkasan transaksi dan penggunaan barang inventaris</p>
                </div>
                <div>
                    <a href="export_csv.php?tanggal_mulai=<?php echo $tanggal_mulai; ?>&tanggal_akhir=<?php echo $tanggal_akhir; ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg inline-flex items-center">
                        <i class="fas fa-download mr-2"></i>
                        Export CSV
                    </a>
                </div>
            </header>

            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <form action="laporan.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?php echo $tanggal_mulai; ?>" class="block w-full border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="<?php echo $tanggal_akhir; ?>" class="block w-full border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">Filter</button>
                    </div>
                     <div>
                        <a href="laporan.php" class="w-full bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 text-center block">Reset Filter</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Total Transaksi</h3>
                        <p class="text-3xl font-bold"><?php echo $total_transaksi; ?></p>
                    </div>
                    <div class="bg-blue-500 text-white p-3 rounded-lg"><i class="fas fa-file-alt fa-lg"></i></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Barang Masuk</h3>
                        <p class="text-3xl font-bold text-green-500"><?php echo $total_masuk; ?></p>
                    </div>
                    <div class="bg-green-500 text-white p-3 rounded-lg"><i class="fas fa-arrow-up fa-lg"></i></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Barang Keluar</h3>
                        <p class="text-3xl font-bold text-red-500"><?php echo $total_keluar; ?></p>
                    </div>
                    <div class="bg-red-500 text-white p-3 rounded-lg"><i class="fas fa-arrow-down fa-lg"></i></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-500">Net Movement</h3>
                        <p class="text-3xl font-bold"><?php echo $net_movement; ?></p>
                    </div>
                    <div class="bg-purple-500 text-white p-3 rounded-lg"><i class="fas fa-chart-bar fa-lg"></i></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4">Barang Paling Sering Diminta</h3>
                    <div class="max-h-64 overflow-y-auto">
                        <?php if (mysqli_num_rows($result_top_barang) > 0) : ?>
                             <?php while($item = mysqli_fetch_assoc($result_top_barang)): ?>
                                <div class="flex justify-between items-center py-2 border-b pr-2">
                                    <span><?php echo htmlspecialchars($item['nama_barang']); ?></span>
                                    <span class="font-bold text-blue-500"><?php echo $item['total_digunakan']; ?> unit</span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                <p class="text-gray-500">Tidak ada data penggunaan barang pada periode ini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                 <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold mb-4">Ringkasan Periode</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between p-3 bg-blue-50 rounded-lg"><span>Total Transaksi</span><span class="font-bold text-blue-600"><?php echo $total_transaksi; ?></span></div>
                        <div class="flex justify-between p-3 bg-green-50 rounded-lg"><span>Barang Masuk</span><span class="font-bold text-green-600"><?php echo $total_masuk; ?></span></div>
                        <div class="flex justify-between p-3 bg-red-50 rounded-lg"><span>Barang Keluar</span><span class="font-bold text-red-600"><?php echo $total_keluar; ?></span></div>
                    </div>
                 </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-bold mb-4 flex items-center space-x-2">
                    <i class="fas fa-list-alt text-gray-600"></i>
                    <span>Detail Transaksi (<?php echo mysqli_num_rows($result_detail); ?>)</span>
                </h3>
                <div class="max-h-[60vh] overflow-y-auto">
                    <?php if (mysqli_num_rows($result_detail) > 0): ?>
                        <table class="w-full text-left">
                            <thead class="sticky top-0 bg-gray-100">
                                <tr>
                                    <th class="py-3 px-4">Tanggal</th>
                                    <th class="py-3 px-4">Barang</th>
                                    <th class="py-3 px-4">Tipe</th>
                                    <th class="py-3 px-4">Jumlah</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($detail = mysqli_fetch_assoc($result_detail)): ?>
                                <tr class="border-b">
                                    <td class="py-3 px-4"><?php echo date('d M Y, H:i', strtotime($detail['tanggal_log'])); ?></td>
                                    <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($detail['nama_barang'] ?? 'Item tidak ditemukan'); ?></td>
                                    <td class="py-3 px-4">
                                        <?php if($detail['tipe'] == 'Masuk'): ?>
                                            <span class="font-semibold text-green-600">Masuk</span>
                                        <?php else: ?>
                                            <span class="font-semibold text-red-600">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4"><?php echo $detail['jumlah']; ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-500"><?php echo htmlspecialchars($detail['keterangan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-12 text-gray-500">
                            <i class="fas fa-file-alt fa-3x mb-3 text-gray-400"></i>
                            <p class="font-bold text-lg">Tidak ada transaksi ditemukan</p>
                            <p class="text-sm text-gray-400">Coba ubah filter tanggal yang Anda gunakan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>