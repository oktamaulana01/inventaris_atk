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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pegawai = $_SESSION['user_id'];
    $id_barang = $_POST['id_barang'] ?? null;
    $jumlah = $_POST['jumlah_diminta'] ?? 0;
    $keterangan = $_POST['keterangan'] ?? '';

    if ($id_barang && $jumlah > 0) {
        $query = "INSERT INTO permintaan 
                  (id_barang, id_pegawai, jumlah_diminta, keterangan, status, tanggal_permintaan) 
                  VALUES ('$id_barang', '$id_pegawai', '$jumlah', '$keterangan', 'Pending', NOW())";

        if (mysqli_query($koneksi, $query)) {
            // Setelah berhasil ajukan permintaan, kembali ke dashboard
            header("Location: dashboard_pegawai.php?success=1");
            exit();
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        echo "⚠️ Harap pilih barang dan masukkan jumlah yang valid.";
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
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-file-signature text-blue-500"></i>
                        Ajukan Permintaan Barang
                    </h2>

                    <form action="buat_permintaan.php" method="POST" class="space-y-5">
                        <!-- Pilih Barang -->
                        <div>
                            <label for="id_barang" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-box-open mr-1 text-gray-400"></i> Pilih Barang
                            </label>
                            <select name="id_barang" id="id_barang" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih Barang --</option>
                                <?php
                                $barang = mysqli_query($koneksi, "SELECT id_barang, nama_barang FROM barang");
                                while ($row = mysqli_fetch_assoc($barang)) {
                                    echo "<option value='{$row['id_barang']}'>{$row['nama_barang']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Jumlah -->
                        <div>
                            <label for="jumlah_diminta" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-sort-numeric-up mr-1 text-gray-400"></i> Jumlah Diminta
                            </label>
                            <input type="number" name="jumlah_diminta" id="jumlah_diminta" min="1" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-comment-alt mr-1 text-gray-400"></i> Keterangan
                            </label>
                            <textarea name="keterangan" id="keterangan" rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Tuliskan alasan atau keperluan (opsional)..."></textarea>
                        </div>

                        <!-- Tombol -->
                        <div class="flex items-center justify-between">
                            <a href="dashboard_pegawai.php"
                            class="bg-gray-300 text-gray-700 px-5 py-2 rounded-md hover:bg-gray-400 transition">
                                <i class="fas fa-arrow-left mr-1"></i> Batal
                            </a>
                            <button type="submit"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                                <i class="fas fa-paper-plane mr-1"></i> Ajukan Permintaan
                            </button>
                        </div>
                    </form>
                </div>
            </form>
        </div>
    </div>
</body>
</html>