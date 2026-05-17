<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// HANYA ADMIN & SUPERADMIN
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    echo "Akses ditolak!";
    exit;
}


// PROSES TAMBAH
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


    mysqli_query(

        $koneksi,

        "INSERT INTO alumni
        (nama,angkatan,jurusan)

        VALUES

        ('$nama','$angkatan','$jurusan')"

    );


    if ($_SESSION['role'] == "superadmin") {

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

    <title>Tambah Data Alumni</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    body {

        background-image: url('telkom.jpeg');

        background-size: cover;

        background-position: center;

        background-repeat: no-repeat;

        background-attachment: fixed;

    }

    .overlay {

        background: rgba(0, 0, 0, .35);

        min-height: 100vh;

    }

    .glass {

        background: rgba(255, 255, 255, .85);

        backdrop-filter: blur(10px);

        border: 1px solid rgba(255, 255, 255, .2);

    }
    </style>

</head>

<body>

    <div class="overlay flex items-center justify-center p-6">

        <div class="glass w-full max-w-xl rounded-[35px] shadow-2xl p-8">


            <div class="text-center mb-8">

                <img src="telkom.png" class="w-24 mx-auto drop-shadow-xl">

                <h1 class="text-3xl font-black text-gray-800 mt-4">

                    Tambah Data Alumni

                </h1>

                <p class="text-gray-600 mt-2">

                    Tambahkan data alumni baru

                </p>

            </div>



            <form method="POST" class="space-y-5">


                <div>

                    <label class="block text-gray-700 font-semibold mb-2">

                        Nama Lengkap

                    </label>

                    <input type="text" name="nama" required placeholder="Masukkan nama alumni"
                        class="w-full px-5 py-4 rounded-2xl border bg-white/80 focus:outline-none focus:ring-2 focus:ring-red-500">

                </div>



                <div>

                    <label class="block text-gray-700 font-semibold mb-2">

                        Angkatan

                    </label>

                    <input type="text" name="angkatan" required placeholder="Contoh: 2026"
                        class="w-full px-5 py-4 rounded-2xl border bg-white/80 focus:outline-none focus:ring-2 focus:ring-red-500">

                </div>



                <div>

                    <label class="block text-gray-700 font-semibold mb-2">

                        Jurusan

                    </label>

                    <select name="jurusan" required
                        class="w-full px-5 py-4 rounded-2xl border bg-white/80 focus:outline-none focus:ring-2 focus:ring-red-500">

                        <option value="">

                            Pilih Jurusan

                        </option>

                        <option value="Rekayasa Perangkat Lunak">

                            Rekayasa Perangkat Lunak

                        </option>

                        <option value="Teknik Komputer Jaringan">

                            Teknik Komputer Jaringan

                        </option>

                        <option value="Animasi">

                            Animasi

                        </option>

                        <option value="Teknik Jaringan Akses Telekomunikasi">

                            Teknik Jaringan Akses Telekomunikasi

                        </option>

                    </select>

                </div>



                <div class="flex gap-3 pt-3">


                    <button type="submit" name="submit"
                        class="flex-1 bg-green-600 text-white py-4 rounded-2xl font-bold hover:bg-green-700 transition">

                        Simpan Data

                    </button>


                    <a href="<?=
                        ($_SESSION['role'] == "superadmin")
                        ? 'dashboard_superadmin.php'
                        : 'dashboard_admin.php'
                        ?>" class="flex-1 bg-gray-100 text-center py-4 rounded-2xl font-bold hover:bg-gray-200">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>