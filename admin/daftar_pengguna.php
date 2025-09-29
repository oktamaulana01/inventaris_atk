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

// --- QUERY DIPERBARUI DENGAN LEFT JOIN ---
// Mengambil semua user dan foto mereka jika ada (dari tabel pegawai)
$query = "SELECT 
            u.id_user, 
            u.nama_lengkap, 
            u.username, 
            u.role, 
            p.foto 
          FROM 
            users AS u
          LEFT JOIN 
            pegawai AS p ON u.id_user = p.id_pegawai
          ORDER BY 
            u.nama_lengkap ASC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna - Inventaris ATK</title>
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
                <a href="daftar_pengguna.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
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
                    <h1 class="text-2xl font-bold">Manajemen Pengguna</h1>
                    <p class="text-gray-600">Kelola semua akun pengguna sistem.</p>
                </div>
                <div>
                    <a href="tambah_user.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-plus mr-2"></i>Tambah Pengguna
                    </a>
                </div>
            </header>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-3 px-4">Foto</th>
                                <th class="py-3 px-4">Nama Lengkap</th>
                                <th class="py-3 px-4">Username</th>
                                <th class="py-3 px-4">Role</th>
                                <th class="py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-b">
                                <td class="py-2 px-4">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                        <?php if (!empty($user['foto'])): ?>
                                            <img src="../uploads/<?php echo htmlspecialchars($user['foto']); ?>" alt="Foto" class="w-full h-full object-cover rounded-full">
                                        <?php else: ?>
                                            <i class="fas fa-user text-gray-400"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($user['nama_lengkap']); ?></td>
                                <td class="py-3 px-4"><?php echo htmlspecialchars($user['username']); ?></td>
                                <td class="py-3 px-4">
                                    <span class="capitalize px-2 py-1 text-xs font-semibold rounded-full <?php echo $user['role'] == 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-200 text-gray-800'; ?>">
                                        <?php echo htmlspecialchars($user['role']); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="detail_pengguna.php?id=<?php echo $user['id_user']; ?>" class="text-green-500 hover:text-green-700 mr-4" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_user.php?id=<?php echo $user['id_user']; ?>" class="text-blue-500 hover:text-blue-700 mr-4" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <?php if ($_SESSION['user_id'] != $user['id_user']): ?>
                                    <a href="hapus_user.php?id=<?php echo $user['id_user']; ?>" class="text-red-500 hover:text-red-700" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>