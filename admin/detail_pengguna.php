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
        <aside class="w-64 bg-white shadow-md h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
            <nav class="mt-6 flex-grow">
                <a href="dashboard.php" class="block py-2.5 px-4 rounded hover:bg-gray-200">Dashboard</a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded hover:bg-gray-200">Manajemen Barang</a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded bg-blue-500 text-white">Daftar Pengguna</a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded hover:bg-gray-200">Permintaan Barang</a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded hover:bg-gray-200">Laporan</a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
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