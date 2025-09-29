<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

$id_admin_login = $_SESSION['user_id'];
// Query untuk mengambil data admin yang sedang login
$query_admin = "SELECT 
                  u.username, u.nama_lengkap,
                  p.divisi, p.email, p.no_hp, p.alamat, p.foto 
                FROM 
                  users AS u
                LEFT JOIN 
                  pegawai AS p ON u.id_user = p.id_pegawai
                WHERE 
                  u.id_user = $id_admin_login";

$result = mysqli_query($koneksi, $query_admin);
$admin_data = mysqli_fetch_assoc($result);

// --- QUERY DIPERBARUI: Tambahkan p.keterangan ---
$query = "SELECT 
            p.id_permintaan,
            b.nama_barang,
            pg.nama_pegawai,
            p.jumlah_diminta,
            p.keterangan, 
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
                <a href="dashboard.php" class="flex items-center space-x-3 py-3 px-6  text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i><span class="font-semibold">Dashboard</span>
                </a>
                <a href="manajemen_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-boxes-stacked w-6 text-center"></i><span class="font-semibold">Manajemen Barang</span>
                </a>
                <a href="daftar_pengguna.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-users w-6 text-center"></i><span class="font-semibold">Daftar Pengguna</span>
                </a>
                <a href="permintaan_barang.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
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
                                <th class="py-3 px-4">Keterangan</th>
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
                                        <td class="py-3 px-4 text-sm text-gray-600 max-w-xs whitespace-normal">
                                            <?php echo !empty($permintaan['keterangan']) ? htmlspecialchars($permintaan['keterangan']) : '-'; ?>
                                        </td>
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
                                                <a href="hapus_permintaan.php?id=<?php echo $permintaan['id_permintaan']; ?>" class="text-red-500 hover:text-red-700" title="Hapus Permanen" onclick="return confirm('PERINGATAN: Aksi ini akan menghapus data permintaan secara permanen dan tidak dapat diurungkan. Lanjutkan?');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                                <span class="text-gray-400"></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-gray-500">Belum ada permintaan barang.</td>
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