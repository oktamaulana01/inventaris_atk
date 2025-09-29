<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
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

$pesan = '';
$id_user = (int)$_GET['id'];

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Ambil password baru
    $role = $_POST['role'];

    // Query UPDATE dasar
    $query = "UPDATE users SET nama_lengkap = '$nama_lengkap', username = '$username', role = '$role'";

    // Jika password baru diisi, tambahkan ke query
    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $query .= ", password = '$password_hashed'";
    }

    $query .= " WHERE id_user = $id_user";

    if (mysqli_query($koneksi, $query)) {
        $pesan = "✅ Data pengguna berhasil diperbarui!";
    } else {
        $pesan = "❌ Terjadi kesalahan: " . mysqli_error($koneksi);
    }
}

// Ambil data user yang akan diedit
$result = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = $id_user");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Inventaris ATK</title>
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
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Edit Pengguna</h1>
                <p class="text-gray-600">Perbarui detail data pengguna.</p>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">
                <?php if (!empty($pesan)): ?>
                    <div class="mb-4 p-4 rounded bg-green-100 text-green-800"><?php echo $pesan; ?></div>
                <?php endif; ?>

                <form action="edit_user.php?id=<?php echo $id_user; ?>" method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" class="shadow border rounded w-full py-2 px-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="shadow border rounded w-full py-2 px-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Password Baru</label>
                        <input type="password" name="password" class="shadow border rounded w-full py-2 px-3" placeholder="Kosongkan jika tidak ingin diubah">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Role</label>
                        <select name="role" class="shadow border rounded w-full py-2 px-3" required>
                            <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="pegawai" <?php echo ($user['role'] == 'pegawai') ? 'selected' : ''; ?>>Pegawai</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-between mt-6">
                        <a href="daftar_pengguna.php" class="text-gray-600 hover:text-gray-800">&larr; Kembali</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>