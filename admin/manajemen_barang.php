<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = mysqli_real_escape_string($koneksi, $_GET['search']);
}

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

// Query daftar barang
$query_barang = "SELECT * FROM barang";

if (!empty($search_keyword)) {
    $query_barang .= " WHERE nama_barang LIKE '%$search_keyword%' OR model_barang LIKE '%$search_keyword%'";
}

$query_barang .= " ORDER BY id_barang DESC";
$result_barang = mysqli_query($koneksi, $query_barang);
$total_barang = mysqli_num_rows($result_barang);

// Query dasar diperbarui untuk mengambil semua kolom
$query = "SELECT * FROM barang";

if (!empty($search_keyword)) {
    $query .= " WHERE nama_barang LIKE '%$search_keyword%' OR model_barang LIKE '%$search_keyword%'";
}


$query .= " ORDER BY id_barang DESC";
$result = mysqli_query($koneksi, $query);
$total_barang = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang - Inventaris ATK</title>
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
                <a href="manajemen_barang.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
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
                    <h1 class="text-2xl font-bold">Manajemen Barang</h1>
                    <p class="text-gray-600">Kelola inventaris dan stok barang ATK</p>
                </div>
                <div>
                    <a href="tambah_barang.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-plus mr-2"></i>Tambah Barang
                    </a>
                </div>
            </header>

            <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                <form action="manajemen_barang.php" method="GET" class="flex items-center">
                    <div class="relative flex-grow">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                        <input type="text" name="search" placeholder="Cari nama atau model barang..." class="pl-10 pr-4 py-2 border rounded-lg w-full" value="<?php echo htmlspecialchars($search_keyword); ?>">
                    </div>
                    <button type="submit" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Cari</button>
                    <?php if (!empty($search_keyword)): ?>
                        <a href="manajemen_barang.php" class="ml-2 p-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold">Daftar Barang (<?php echo $total_barang; ?>)</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-3 px-4">Gambar</th>
                                <th class="py-3 px-4">Nama & Model Barang</th>
                                <th class="py-3 px-4">Stok</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_barang > 0) : ?>
                                <?php while ($barang = mysqli_fetch_assoc($result)) : ?>
                                    <tr class="border-b">
                                        <td class="py-2 px-4">
                                            <div class="w-16 h-16 bg-gray-200 flex items-center justify-center rounded-md">
                                                <?php if (!empty($barang['gambar_barang'])): ?>
                                                    <img src="../uploads/<?php echo htmlspecialchars($barang['gambar_barang']); ?>" alt="Gambar Barang" class="w-full h-full object-contain rounded-md">
                                                <?php else: ?>
                                                    <i class="fas fa-box-open text-gray-400"></i>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($barang['nama_barang']); ?></p>
                                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($barang['model_barang']); ?></p>
                                        </td>
                                        <td class="py-3 px-4"><?php echo $barang['stok'] . ' ' . htmlspecialchars($barang['satuan']); ?></td>
                                        <td class="py-3 px-4">
                                            <?php
                                            if ($barang['stok'] <= $barang['stok_minimal']) {
                                                echo '<span class="bg-yellow-200 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Stok Rendah</span>';
                                            } else {
                                                echo '<span class="bg-green-200 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Tersedia</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <a href="detail_barang.php?id=<?php echo $barang['id_barang']; ?>" class="text-green-500 hover:text-green-700 mr-4" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit_barang.php?id=<?php echo $barang['id_barang']; ?>" class="text-blue-500 hover:text-blue-700 mr-4" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="hapus_barang.php?id=<?php echo $barang['id_barang']; ?>" class="text-red-500 hover:text-red-700" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">Tidak ada barang yang ditemukan.</td>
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