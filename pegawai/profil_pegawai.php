<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pegawai') {
    header("Location: ../login.php");
    exit();
}

require_once '../config.php';

$id_pegawai_login = $_SESSION['user_id'];
$query_pegawai = "SELECT nama_pegawai, divisi, email, no_hp, alamat, foto 
                  FROM pegawai 
                  WHERE id_pegawai = $id_pegawai_login";
$result_pegawai = mysqli_query($koneksi, $query_pegawai);
$pegawai_data = mysqli_fetch_assoc($result_pegawai);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="flex">
    <!-- Sidebar Pegawai -->
    <aside class="w-64 bg-white shadow-md h-screen flex flex-col">
        <div class="p-6 flex items-center space-x-4">
            <div class="bg-blue-600 p-2 rounded-lg">
                <i class="fas fa-box-archive fa-lg text-white"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-gray-800">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
        </div>

        <div class="px-6 py-4">
            <a href="profil_pegawai.php"
               class="block bg-gradient-to-br from-blue-50 to-indigo-100 p-4 rounded-lg hover:shadow-lg transition">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                        <?php if (!empty($pegawai_data['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($pegawai_data['foto']); ?>"
                                 alt="Foto Profil"
                                 class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-user text-2xl text-gray-500"></i>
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
            <a href="dashboard_pegawai.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                <i class="fas fa-tachometer-alt w-6 text-center"></i>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="buat_permintaan.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                <i class="fas fa-file-alt w-6 text-center"></i>
                <span class="font-semibold">Permintaan Barang</span>
            </a>
            <a href="profil_pegawai.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
                <i class="fas fa-user w-6 text-center"></i>
                <span class="font-semibold">Profil Saya</span>
            </a>
        </nav>

        <div class="p-6">
            <a href="../logout.php"
               class="flex items-center justify-center space-x-3 py-3 px-6 text-red-500 border border-red-200 rounded-lg hover:bg-red-500 hover:text-white transition">
                <i class="fas fa-sign-out-alt"></i>
                <span class="font-semibold">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        <header class="mb-8">
            <h1 class="text-2xl font-bold">Profil Pegawai</h1>
            <p class="text-gray-600">Detail informasi pegawai</p>
        </header>

        <div class="bg-white p-8 rounded-lg shadow-md max-w-3xl mx-auto">
            <!-- Foto + Nama -->
            <div class="flex flex-col items-center">
                <?php if (!empty($pegawai_data['foto'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($pegawai_data['foto']); ?>"
                         alt="Foto Profil"
                         class="w-32 h-32 rounded-full object-cover border-2 border-gray-300 cursor-pointer mb-4"
                         onclick="openModal(this.src)">
                <?php else: ?>
                    <i class="fas fa-user-circle text-gray-400 text-9xl mb-4"></i>
                <?php endif; ?>

                <h2 class="text-3xl font-bold text-gray-800">
                    <?php echo htmlspecialchars($pegawai_data['nama_pegawai']); ?>
                </h2>
                <p class="text-lg font-semibold text-blue-600 mb-6">
                    Pegawai<?php echo !empty($pegawai_data['divisi']) ? ' &middot; ' . htmlspecialchars($pegawai_data['divisi']) : ''; ?>
                </p>
            </div>

            <!-- Detail -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
                <div class="text-center md:text-left">
                    <p class="text-sm text-gray-500">Username</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">No. HP</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($pegawai_data['no_hp']); ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($pegawai_data['email']); ?></p>
                </div>
                <div class="text-center md:text-left">
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($pegawai_data['alamat']); ?></p>
                </div>
            </div>
        </div>
    </main>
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
</body>
</html>
