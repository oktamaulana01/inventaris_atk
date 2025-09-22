<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

// Cek ID barang dari URL, jika tidak ada, kembalikan
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manajemen_barang.php");
    exit();
}
$id_barang = (int)$_GET['id'];

// Ambil data detail barang
$query_barang = "SELECT * FROM barang WHERE id_barang = $id_barang";
$result_barang = mysqli_query($koneksi, $query_barang);
$barang = mysqli_fetch_assoc($result_barang);

// Jika barang tidak ditemukan, kembalikan
if (!$barang) {
    header("Location: manajemen_barang.php");
    exit();
}

// Ambil riwayat transaksi barang dari log_stok
$query_log = "SELECT * FROM log_stok WHERE id_barang = $id_barang ORDER BY tanggal_log DESC";
$result_log = mysqli_query($koneksi, $query_log);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang - <?php echo htmlspecialchars($barang['nama_barang']); ?></title>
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
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Dashboard</a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">Manajemen Barang</a>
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

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold">Detail Barang</h1>
                    <p class="text-gray-600">Informasi lengkap dan riwayat barang.</p>
                </div>
                <div>
                    <a href="manajemen_barang.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md mb-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <div class="w-full md:w-1/3 flex-shrink-0">
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <?php if (!empty($barang['gambar_barang'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($barang['gambar_barang']); ?>" alt="Gambar Barang" class="w-full h-full object-contain rounded-lg">
                            <?php else: ?>
                                <i class="fas fa-box-open text-gray-400 text-6xl"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="w-full md:w-2/3">
                        <h2 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($barang['nama_barang']); ?></h2>
                        <p class="text-lg text-gray-500 mb-4"><?php echo htmlspecialchars($barang['model_barang']); ?></p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-sm font-semibold text-gray-500">Stok Saat Ini</span>
                                <p class="text-2xl font-bold"><?php echo $barang['stok'] . ' ' . htmlspecialchars($barang['satuan']); ?></p>
                            </div>
                            <div>
                                <span class="text-sm font-semibold text-gray-500">Status</span>
                                <p><?php
                                    if ($barang['stok'] <= $barang['stok_minimal']) {
                                        echo '<span class="bg-yellow-200 text-yellow-800 font-semibold px-3 py-1 rounded-full">Stok Rendah</span>';
                                    } else {
                                        echo '<span class="bg-green-200 text-green-800 font-semibold px-3 py-1 rounded-full">Tersedia</span>';
                                    }
                                ?></p>
                            </div>
                            <div>
                                <span class="text-sm font-semibold text-gray-500">Stok Minimal</span>
                                <p class="text-lg"><?php echo $barang['stok_minimal'] . ' ' . htmlspecialchars($barang['satuan']); ?></p>
                            </div>
                            <div>
                                <span class="text-sm font-semibold text-gray-500">Kode Barang</span>
                                <p class="text-lg"><?php echo str_pad($barang['id_barang'], 2, '0', STR_PAD_LEFT); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-bold mb-4">Riwayat Transaksi Barang</h3>
                <div class="max-h-96 overflow-y-auto">
                    <table class="w-full text-left">
                        <thead class="sticky top-0 bg-gray-100">
                            <tr>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-4">Tipe</th>
                                <th class="py-3 px-4">Jumlah</th>
                                <th class="py-3 px-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_log) > 0): ?>
                                <?php while ($log = mysqli_fetch_assoc($result_log)): ?>
                                <tr class="border-b">
                                    <td class="py-3 px-4"><?php echo date('d M Y, H:i', strtotime($log['tanggal_log'])); ?></td>
                                    <td class="py-3 px-4">
                                        <?php if($log['tipe'] == 'Masuk'): ?>
                                            <span class="font-semibold text-green-600">Masuk</span>
                                        <?php else: ?>
                                            <span class="font-semibold text-red-600">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4"><?php echo $log['jumlah']; ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-600"><?php echo htmlspecialchars($log['keterangan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-6 text-gray-500">Belum ada riwayat transaksi untuk barang ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>