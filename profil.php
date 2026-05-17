<?php
session_start();
include 'koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil ID dari Session
$id_user = $_SESSION['id'];

// 3. Ambil data gabungan
$query = mysqli_query($koneksi, "SELECT * FROM users
                                 LEFT JOIN alumni ON users.user_id = alumni.id_alumni 
                                 WHERE users.user_id = '$id_user'");

$user = mysqli_fetch_assoc($query);

// 4. Proses Update Data
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    // Cek apakah data alumni sudah ada atau belum
    $cekAlumni = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni = '$id_user'");

    if (mysqli_num_rows($cekAlumni) > 0) {
        $sqlAlumni = "UPDATE alumni SET 
                        nama = '$nama', 
                        angkatan = '$angkatan', 
                        jurusan = '$jurusan' 
                      WHERE id_alumni = '$id_user'";
    } else {
        $sqlAlumni = "INSERT INTO alumni (id_alumni, nama, angkatan, jurusan) 
                      VALUES ('$id_user', '$nama', '$angkatan', '$jurusan')";
    }

    $updateAlumni = mysqli_query($koneksi, $sqlAlumni);

    if ($updateAlumni) {
        echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location='dashboard_user.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil -
        <?= htmlspecialchars($user['username'] ?? 'User'); ?>
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    body {
        background-image: url('p.jpeg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    </style>
</head>

<body class="min-h-screen bg-black/50 flex items-center justify-center p-4">

    <div class="bg-white/90 backdrop-blur-md w-full max-w-md p-8 rounded-2xl shadow-2xl border-t-4 border-red-600">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-red-700">Edit Profil Pribadi</h2>
            <p class="text-gray-600 text-sm">
                Halo, <span class="font-bold text-red-600">
                    <?= htmlspecialchars($user['username'] ?? 'User'); ?>
                </span>. Silakan perbarui data diri Anda.
            </p>
        </div>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Username Login (Tetap)</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? ''); ?>"
                    class="w-full mt-1 p-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed outline-none"
                    readonly>
            </div>

            <hr class="border-gray-300">

            <div>
                <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($user['nama'] ?? ''); ?>"
                    class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Angkatan (Tahun)</label>
                <input type="number" name="angkatan" value="<?= htmlspecialchars($user['angkatan'] ?? ''); ?>"
                    class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none"
                    placeholder="Contoh: 2020" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Jurusan</label>
                <select name="jurusan"
                    class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none"
                    required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Rekayasa Perangkat Lunak"
                        <?= ($user['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : ''; ?>>Rekayasa Perangkat
                        Lunak</option>
                    <option value="Animasi" <?= ($user['jurusan'] == 'Animasi') ? 'selected' : ''; ?>>Animasi</option>
                    <option value="Teknik Komputer Jaringan"
                        <?= ($user['jurusan'] == 'Teknik Komputer Jaringan') ? 'selected' : ''; ?>>Teknik Komputer
                        Jaringan</option>
                    <option value="Teknik Jaringan Akses Telekomunikasi"
                        <?= ($user['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : ''; ?>>
                        Teknik Jaringan Akses Telekomunikasi</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="simpan"
                    class="flex-1 bg-red-600 text-white py-2 rounded-lg font-bold hover:bg-red-700 transition shadow-lg">
                    Simpan Perubahan
                </button>
                <a href="dashboard_user.php"
                    class="flex-1 bg-gray-200 text-center text-gray-700 py-2 rounded-lg font-bold hover:bg-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>

</html>