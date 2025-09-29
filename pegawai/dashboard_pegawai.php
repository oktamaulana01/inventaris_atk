<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pegawai') {
    header("Location: ../login.php"); // Arahkan ke login.php
    exit();
}

require_once '../config.php';

$id_pegawai_login = $_SESSION['user_id'];

$query_pegawai = "SELECT nama_pegawai, foto 
                  FROM pegawai 
                  WHERE id_pegawai = $id_pegawai_login";

$result_pegawai = mysqli_query($koneksi, $query_pegawai);
$pegawai_data = mysqli_fetch_assoc($result_pegawai);


// Ambil ID pegawai yang sedang login dari session
$id_pegawai_login = $_SESSION['user_id'];
$nama_pegawai_login = $_SESSION['nama_lengkap'];

// --- PENGAMBILAN DATA UNTUK STATISTIK ---
// 1. Total Permintaan
$q_total = mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE id_pegawai = $id_pegawai_login");
$total_permintaan = mysqli_fetch_assoc($q_total)['total'] ?? 0;

// 2. Permintaan Pending
$q_pending = mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE id_pegawai = $id_pegawai_login AND status = 'Pending'");
$total_pending = mysqli_fetch_assoc($q_pending)['total'] ?? 0;

// 3. Permintaan Disetujui
$q_disetujui = mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE id_pegawai = $id_pegawai_login AND status = 'Disetujui'");
$total_disetujui = mysqli_fetch_assoc($q_disetujui)['total'] ?? 0;

// --- PENGAMBILAN DATA UNTUK TABEL RIWAYAT ---
$query_riwayat = "SELECT 
                    p.tanggal_permintaan,
                    b.nama_barang,
                    p.jumlah_diminta,
                    p.status,
                    p.tanggal_diproses
                  FROM 
                    permintaan AS p
                  JOIN 
                    barang AS b ON p.id_barang = b.id_barang
                  WHERE 
                    p.id_pegawai = $id_pegawai_login
                  ORDER BY 
                    p.tanggal_permintaan DESC";
$result_riwayat = mysqli_query($koneksi, $query_riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - Sistem Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <div class="flex">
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
            <a href="profil_pegawai.php" class="block bg-gradient-to-br from-blue-50 to-indigo-100 p-4 rounded-lg hover:shadow-lg transition">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <?php if (!empty($pegawai_data['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($pegawai_data['foto']); ?>" 
                                alt="Foto Profil" 
                                class="w-full h-full object-cover rounded-full">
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
        <a href="dashboard_pegawai.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
            <i class="fas fa-tachometer-alt w-6 text-center"></i>
            <span class="font-semibold">Dashboard</span>
        </a>
        <a href="buat_permintaan.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
            <i class="fas fa-file-alt w-6 text-center"></i>
            <span class="font-semibold">Permintaan Barang</span>
        </a>
        <a href="profil_pegawai.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
            <i class="fas fa-user w-6 text-center"></i>
            <span class="font-semibold">Profil Saya</span>
        </a>
    </nav>

    <div class="p-6">
        <a href="../logout.php" class="flex items-center justify-center space-x-3 py-3 px-6 text-red-500 border border-red-200 rounded-lg hover:bg-red-500 hover:text-white transition">
            <i class="fas fa-sign-out-alt"></i>
            <span class="font-semibold">Logout</span>
        </a>
    </div>
</aside>

        <main class="flex-1 p-10">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Selamat Datang, <?php echo htmlspecialchars($nama_pegawai_login); ?>!</h1>
                <p class="text-gray-600">Berikut adalah ringkasan aktivitas permintaan barang Anda.</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Permintaan</h3>
                    <p class="text-3xl font-bold"><?php echo $total_permintaan; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Menunggu Persetujuan</h3>
                    <p class="text-3xl font-bold text-yellow-500"><?php echo $total_pending; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Telah Disetujui</h3>
                    <p class="text-3xl font-bold text-green-500"><?php echo $total_disetujui; ?></p>
                </div>
            </div>

            <div class="mb-8">
                <a href="buat_permintaan.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i>Ajukan Permintaan Barang Baru
                </a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-bold mb-4">Riwayat Permintaan Anda</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="py-3 px-4">Tanggal Diajukan</th>
                                <th class="py-3 px-4">Nama Barang</th>
                                <th class="py-3 px-4">Jumlah</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_riwayat) > 0) : ?>
                                <?php while ($riwayat = mysqli_fetch_assoc($result_riwayat)) : ?>
                                    <tr class="border-b">
                                        <td class="py-3 px-4"><?php echo date('d M Y, H:i', strtotime($riwayat['tanggal_permintaan'])); ?></td>
                                        <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($riwayat['nama_barang']); ?></td>
                                        <td class="py-3 px-4"><?php echo $riwayat['jumlah_diminta']; ?></td>
                                        <td class="py-3 px-4">
                                            <?php
                                                $status = $riwayat['status'];
                                                $badge_color = 'bg-gray-400';
                                                if ($status == 'Disetujui') $badge_color = 'bg-green-500';
                                                if ($status == 'Pending') $badge_color = 'bg-yellow-500';
                                                if ($status == 'Ditolak') $badge_color = 'bg-red-500';
                                            ?>
                                            <span class="text-white text-xs font-bold px-3 py-1 rounded-full <?php echo $badge_color; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Anda belum pernah mengajukan permintaan.</td>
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