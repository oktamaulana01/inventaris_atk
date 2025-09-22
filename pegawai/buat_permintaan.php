<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pegawai') {
    header("Location: ../login.php"); // Arahkan ke login.php
    exit();
}
require_once '../config.php';

$id_pegawai_login = $_SESSION['user_id'];
$pesan = '';

// Ambil daftar barang yang stoknya > 0
$query_barang = "SELECT id_barang, nama_barang, stok, satuan FROM barang WHERE stok > 0 ORDER BY nama_barang ASC";
$result_barang = mysqli_query($koneksi, $query_barang);

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang = (int)$_POST['id_barang'];
    $jumlah_diminta = (int)$_POST['jumlah_diminta'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    if ($id_barang > 0 && $jumlah_diminta > 0) {
        $q_cek_stok = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang = $id_barang");
        $data_stok = mysqli_fetch_assoc($q_cek_stok);
        $stok_tersedia = $data_stok['stok'];

        if ($jumlah_diminta <= $stok_tersedia) {
            $query_insert = "INSERT INTO permintaan (id_barang, id_pegawai, jumlah_diminta, keterangan, status) 
                             VALUES ($id_barang, $id_pegawai_login, $jumlah_diminta, '$keterangan', 'Pending')";
            
            if (mysqli_query($koneksi, $query_insert)) {
                $pesan = "✅ Permintaan Anda telah berhasil diajukan.";
                $result_barang = mysqli_query($koneksi, $query_barang);
            } else {
                $pesan = "❌ Terjadi kesalahan saat mengajukan permintaan.";
            }
        } else {
            $pesan = "⚠️ Gagal, jumlah yang diminta melebihi stok yang tersedia (" . $stok_tersedia . ").";
        }
    } else {
        $pesan = "⚠️ Harap pilih barang dan isi jumlah yang valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Permintaan Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-200 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg">
        <div class="mb-4">
            <a href="dashboard_pegawai.php" class="text-gray-600 hover:text-blue-600 font-semibold inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
        
        <div class="bg-white p-8 rounded-xl shadow-lg">
            <header class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Formulir Permintaan ATK</h1>
                <p class="text-gray-500 mt-2">Pilih barang yang tersedia dan ajukan permintaan Anda.</p>
            </header>

            <?php if (!empty($pesan)) : ?>
                <div class="mb-6 p-4 rounded text-center <?php echo (strpos($pesan, 'berhasil') !== false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo $pesan; ?>
                </div>
            <?php endif; ?>

            <form action="buat_permintaan.php" method="POST">
                <div class="mb-6">
                    <label for="id_barang" class="block text-gray-700 font-bold mb-2">Pilih Barang</label>
                    <select id="id_barang" name="id_barang" class="shadow border rounded w-full py-3 px-4 text-gray-700" required>
                        <option value="">-- Pilih Barang yang Tersedia --</option>
                        <?php mysqli_data_seek($result_barang, 0); ?>
                        <?php while ($barang = mysqli_fetch_assoc($result_barang)) : ?>
                            <option value="<?php echo $barang['id_barang']; ?>">
                                <?php echo htmlspecialchars($barang['nama_barang']) . " (Stok: " . $barang['stok'] . " " . $barang['satuan'] . ")"; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="jumlah_diminta" class="block text-gray-700 font-bold mb-2">Jumlah yang Diminta</label>
                    <input type="number" id="jumlah_diminta" name="jumlah_diminta" min="1" class="shadow border rounded w-full py-3 px-4 text-gray-700" placeholder="Masukkan jumlah" required>
                </div>

                <div class="mb-6">
                    <label for="keterangan" class="block text-gray-700 font-bold mb-2">Keterangan (Opsional)</label>
                    <textarea id="keterangan" name="keterangan" rows="3" class="shadow border rounded w-full py-3 px-4 text-gray-700" placeholder="Contoh: Untuk keperluan rapat tanggal 25"></textarea>
                </div>

                <div class="flex items-center justify-center mt-8">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg w-full">
                        Ajukan Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>