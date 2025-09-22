<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit();
}
require_once '../config.php';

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
    <title>Edit Pengguna - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script>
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