<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: daftar_pengguna.php");
    exit();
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

$id_user = (int)$_GET['id'];

// Query untuk mengambil semua detail data pengguna dengan LEFT JOIN
$query = "SELECT 
            u.username, u.role,
            p.*
          FROM 
            users AS u
          LEFT JOIN 
            pegawai AS p ON u.id_user = p.id_pegawai
          WHERE 
            u.id_user = $id_user";

$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: daftar_pengguna.php");
    exit();
}

// Gunakan nama_lengkap dari tabel users jika tidak ada di pegawai (untuk admin)
$nama_lengkap = $user['nama_pegawai'] ?? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_lengkap FROM users WHERE id_user=$id_user"))['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengguna - <?php echo htmlspecialchars($nama_lengkap); ?></title>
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
                    <h1 class="text-2xl font-bold">Detail Pengguna</h1>
                    <p class="text-gray-600">Informasi lengkap pengguna sistem.</p>
                </div>
                <div>
                    <a href="daftar_pengguna.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                    <div class="w-40 h-40 rounded-full bg-gray-200 flex-shrink-0">
                        <?php if (!empty($user['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($user['foto']); ?>" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-user fa-4x"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="w-full">
                        <h2 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($nama_lengkap); ?></h2>
                        <p class="text-lg text-gray-500 mb-6 capitalize"><?php echo htmlspecialchars($user['role']); ?> <?php echo ($user['role'] == 'pegawai' && !empty($user['divisi'])) ? ' - ' . htmlspecialchars($user['divisi']) : ''; ?></p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                            <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">Username</span>
                                <p class="text-gray-800"><?php echo htmlspecialchars($user['username']); ?></p>
                            </div>
                            <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">Email</span>
                                <p class="text-gray-800"><?php echo !empty($user['email']) ? htmlspecialchars($user['email']) : '-'; ?></p>
                            </div>
                            <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">No. HP</span>
                                <p class="text-gray-800"><?php echo !empty($user['no_hp']) ? htmlspecialchars($user['no_hp']) : '-'; ?></p>
                            </div>
                            <div class="border-b py-2 md:col-span-2">
                                <span class="text-sm font-semibold text-gray-500">Alamat</span>
                                <p class="text-gray-800"><?php echo !empty($user['alamat']) ? nl2br(htmlspecialchars($user['alamat'])) : '-'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>