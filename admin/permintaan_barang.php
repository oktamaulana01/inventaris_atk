<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); // Arahkan ke login.php
    exit();
}
require_once '../config.php';

// Query untuk mengambil data permintaan dengan JOIN ke tabel barang dan pegawai
$query = "SELECT 
            p.id_permintaan,
            b.nama_barang,
            pg.nama_pegawai,
            p.jumlah_diminta,
            p.status,
            p.tanggal_permintaan
          FROM 
            permintaan AS p
          JOIN 
            barang AS b ON p.id_barang = b.id_barang
          JOIN 
            pegawai AS pg ON p.id_pegawai = pg.id_pegawai
          ORDER BY 
            p.tanggal_permintaan DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Barang - Inventaris ATK</title>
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
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Dashboard
                </a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Manajemen Barang
                </a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Daftar Pengguna
                </a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">
                    Permintaan Barang
                </a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Laporan
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </aside>
        <main class="flex-1 p-10">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Proses Permintaan Barang</h1>
                <p class="text-gray-600">Setujui atau tolak permintaan barang yang masuk dari pegawai.</p>
            </header>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="max-h-[75vh] overflow-y-auto">
                    <table class="w-full text-left">
                        <thead class="sticky top-0 bg-gray-100">
                            <tr>
                                <th class="py-3 px-4">Pegawai</th>
                                <th class="py-3 px-4">Nama Barang</th>
                                <th class="py-3 px-4">Jumlah</th>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0) : ?>
                                <?php while ($permintaan = mysqli_fetch_assoc($result)) : ?>
                                    <tr class="border-b">
                                        <td class="py-3 px-4"><?php echo htmlspecialchars($permintaan['nama_pegawai']); ?></td>
                                        <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($permintaan['nama_barang']); ?></td>
                                        <td class="py-3 px-4"><?php echo $permintaan['jumlah_diminta']; ?></td>
                                        <td class="py-3 px-4"><?php echo date('d M Y, H:i', strtotime($permintaan['tanggal_permintaan'])); ?></td>
                                        <td class="py-3 px-4">
                                            <?php
                                                $status = $permintaan['status'];
                                                $badge_color = 'bg-gray-400';
                                                if ($status == 'Disetujui') $badge_color = 'bg-green-500';
                                                if ($status == 'Pending') $badge_color = 'bg-yellow-500';
                                                if ($status == 'Ditolak') $badge_color = 'bg-red-500';
                                            ?>
                                            <span class="text-white text-xs font-bold px-3 py-1 rounded-full <?php echo $badge_color; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <?php if ($status == 'Pending') : ?>
                                                <a href="proses_permintaan.php?id=<?php echo $permintaan['id_permintaan']; ?>&action=setujui" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600" onclick="return confirm('Setujui permintaan ini?')">Setujui</a>
                                                <a href="proses_permintaan.php?id=<?php echo $permintaan['id_permintaan']; ?>&action=tolak" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 ml-2" onclick="return confirm('Tolak permintaan ini?')">Tolak</a>
                                            <?php else : ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">Belum ada permintaan barang.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>