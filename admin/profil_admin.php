<?php
session_start();
// Lindungi halaman, hanya untuk role 'admin'
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../config.php';

// Ambil ID admin yang sedang login dari session
$id_admin_login = $_SESSION['user_id'];

// --- QUERY DIPERBARUI: Ambil semua data profil admin termasuk divisi ---
$query = "SELECT 
            u.username, u.nama_lengkap,
            p.divisi, p.email, p.no_hp, p.alamat, p.foto 
          FROM 
            users AS u
          LEFT JOIN 
            pegawai AS p ON u.id_user = p.id_pegawai
          WHERE 
            u.id_user = $id_admin_login";

$result = mysqli_query($koneksi, $query);
$admin_data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, handle error
if (!$admin_data) {
    die("Gagal memuat data admin.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - <?php echo htmlspecialchars($admin_data['nama_lengkap']); ?></title>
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
                <a href="permintaan_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-file-alt w-6 text-center"></i><span class="font-semibold">Permintaan Barang</span>
                </a>
                <a href="laporan.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-chart-line w-6 text-center"></i><span class="font-semibold">Laporan</span>
                </a>
                 <a href="profil_admin.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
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
                <h1 class="text-2xl font-bold">Profil Administrator</h1>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl">
                <div class="flex justify-center mb-6">
                    <?php if (!empty($admin_data['foto'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($admin_data['foto']); ?>"
                            alt="Foto Profil"
                            class="w-32 h-32 rounded-full object-cover border-2 border-gray-300 cursor-pointer"
                            onclick="openModal(this.src)">
                    <?php else: ?>
                        <i class="fas fa-user-circle text-gray-400 text-9xl"></i>
                    <?php endif; ?>
                </div>
                <!-- Modal Foto -->
                <div id="imageModal"
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
                    <span class="absolute top-5 right-8 text-white text-3xl font-bold cursor-pointer"
                        onclick="closeModal()">&times;</span>
                    <img id="modalImage" src="" class="max-w-[90%] max-h-[90%] rounded-lg shadow-lg">
                </div>

                <script>
                    function openModal(src) {
                        document.getElementById("imageModal").classList.remove("hidden");
                        document.getElementById("modalImage").src = src;
                    }

                    function closeModal() {
                        document.getElementById("imageModal").classList.add("hidden");
                    }
                </script>
                    <div class="flex flex-col items-center mt-4">
                        <h2 class="text-3xl font-bold text-gray-800">
                            <?php echo htmlspecialchars($admin_data['nama_lengkap']); ?>
                        </h2>
                        <p class="text-lg font-semibold text-blue-600 mb-6">
                            Admin<?php echo !empty($admin_data['divisi']) ? ' &middot; ' . htmlspecialchars($admin_data['divisi']) : ''; ?>
                        </p>
                    </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                            <div class="border-b-2 border-gray-100 pb-2">
                                <span class="text-sm font-semibold text-gray-500 block">Username</span>
                                <p class="text-gray-800 text-lg"><?php echo htmlspecialchars($admin_data['username']); ?></p>
                            </div>
                             <div class="border-b-2 border-gray-100 pb-2">
                                <span class="text-sm font-semibold text-gray-500 block">Email</span>
                                <p class="text-gray-800 text-lg"><?php echo !empty($admin_data['email']) ? htmlspecialchars($admin_data['email']) : '-'; ?></p>
                            </div>
                             <div class="border-b-2 border-gray-100 pb-2">
                                <span class="text-sm font-semibold text-gray-500 block">No. HP</span>
                                <p class="text-gray-800 text-lg"><?php echo !empty($admin_data['no_hp']) ? htmlspecialchars($admin_data['no_hp']) : '-'; ?></p>
                            </div>
                             <div class="border-b-2 border-gray-100 pb-2">
                                <span class="text-sm font-semibold text-gray-500 block">Alamat</span>
                                <p class="text-gray-800 text-lg"><?php echo !empty($admin_data['alamat']) ? htmlspecialchars($admin_data['alamat']) : '-'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>