<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// Ambil data lama
$data = mysqli_query(
    $koneksi,
    "SELECT * FROM alumni WHERE id_alumni='$id'"
);

$d = mysqli_fetch_assoc($data);

if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}


// PROSES UPDATE
if (isset($_POST['submit'])) {

    $nama = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama']
    );

    $angkatan = mysqli_real_escape_string(
        $koneksi,
        $_POST['angkatan']
    );

    $jurusan = mysqli_real_escape_string(
        $koneksi,
        $_POST['jurusan']
    );

    // nama lama
    $namaLama = $d['nama'];

    // update tabel alumni
    mysqli_query(
        $koneksi,
        "UPDATE alumni SET
        nama='$nama',
        angkatan='$angkatan',
        jurusan='$jurusan'
        WHERE id_alumni='$id'"
    );

    // sinkron username users
    mysqli_query(
        $koneksi,
        "UPDATE users
        SET username='$nama'
        WHERE username='$namaLama'"
    );


    // redirect
    if ($_SESSION['role'] == 'superadmin') {

        header("Location: dashboard_superadmin.php");

    } else {

        header("Location: dashboard_admin.php");

    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Alumni</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    body {
        background-image: url('telkom.jpeg');
        background-size: cover;
        background-position: center;
        background-position: center;
        background-attachment: fixed;
    }

    .overlay {
        background: rgba(0, 0, 0, .35);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
    }

    .glass {
        background: rgba(255, 255, 255, .88);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, .3);
    }
    </style>

</head>

<body>

    <div class="overlay">

        <div class="glass p-8 rounded-[35px] shadow-2xl w-full max-w-lg">

            <div class="text-center mb-6">

                <img src="telkom.png" class="w-24 mx-auto">

                <h2 class="text-3xl font-black text-gray-800 mt-4">

                    Edit Data

                    <span class="text-red-600">

                        Alumni

                    </span>

                </h2>

                <p class="text-gray-500 mt-2">

                    Perbarui data alumni

                </p>

            </div>


            <form method="POST" class="space-y-5">

                <div>

                    <label class="font-semibold text-gray-700">

                        Nama

                    </label>

                    <input type="text" name="nama" required value="<?= htmlspecialchars($d['nama']) ?>"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>



                <div>

                    <label class="font-semibold text-gray-700">

                        Angkatan

                    </label>

                    <input type="text" name="angkatan" required value="<?= htmlspecialchars($d['angkatan']) ?>"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>



                <div>

                    <label class="font-semibold text-gray-700">

                        Jurusan

                    </label>

                    <select name="jurusan" required
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                        <option value="">
                            Pilih Jurusan
                        </option>

                        <option value="Rekayasa Perangkat Lunak"
                            <?= ($d['jurusan'] == "Rekayasa Perangkat Lunak") ? "selected" : "" ?>>
                            Rekayasa Perangkat Lunak
                        </option>

                        <option value="Teknik Komputer Jaringan"
                            <?= ($d['jurusan'] == "Teknik Komputer Jaringan") ? "selected" : "" ?>>
                            Teknik Komputer Jaringan
                        </option>

                        <option value="Animasi" <?= ($d['jurusan'] == "Animasi") ? "selected" : "" ?>>
                            Animasi
                        </option>

                        <option value="Teknik Jaringan Akses Telekomunikasi"
                            <?= ($d['jurusan'] == "Teknik Jaringan Akses Telekomunikasi") ? "selected" : "" ?>>
                            Teknik Jaringan Akses Telekomunikasi
                        </option>

                    </select>

                </div>


                <button type="submit" name="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-2xl font-bold hover:bg-red-700 transition">

                    Update Data

                </button>


                <a href="<?= ($_SESSION['role'] == "superadmin")
                    ? 'dashboard_superadmin.php'
                    : 'dashboard_admin.php'; ?>" class="block text-center mt-4 text-gray-500 hover:text-red-600">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</body>

</html>