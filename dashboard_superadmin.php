<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// HANYA SUPERADMIN
if ($_SESSION['role'] != 'superadmin') {
    echo "Akses ditolak!";
    exit;
}

// AMBIL DATA
$data = mysqli_query($koneksi, "SELECT * FROM alumni");
$total = mysqli_num_rows($data);

// TOTAL USER
$userTotal = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM users")
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin</title>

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
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, .3);
    }
    </style>
</head>

<body>

    <div class="overlay">

        <div class="max-w-7xl mx-auto px-6 py-8">

            <!-- HEADER -->

            <div class="glass rounded-[35px] p-8 shadow-2xl mb-8">

                <div class="grid md:grid-cols-2 gap-8 items-center">

                    <div>

                        <p class="text-red-600 font-bold tracking-[4px]">
                            SUPER ADMIN PANEL
                        </p>

                        <h1 class="text-5xl font-black text-gray-800 mt-3 leading-tight">

                            Dashboard
                            <span class="text-red-600">
                                Super Admin
                            </span>

                        </h1>

                        <p class="text-gray-700 mt-4 text-lg">

                            Kelola seluruh data alumni,
                            tambah, edit, dan hapus data alumni.

                        </p>

                        <div class="flex flex-wrap gap-4 mt-8">

                            <a href="tambah.php"
                                class="bg-green-600 text-white px-7 py-3 rounded-2xl shadow-lg hover:bg-green-700 hover:scale-105 transition">

                                + Tambah Data

                            </a>


                            <a href="logout.php"
                                class="bg-red-600 text-white px-7 py-3 rounded-2xl shadow-lg hover:bg-red-700 hover:scale-105 transition">

                                Logout

                            </a>

                        </div>

                    </div>


                    <div class="hidden md:flex justify-center">

                        <img src="telkom.png" class="w-72 drop-shadow-2xl">

                    </div>

                </div>

            </div>



            <!-- CARD INFO -->

            <div class="grid md:grid-cols-3 gap-6 mb-8">


                <div class="glass p-6 rounded-3xl shadow-xl">

                    <p class="text-gray-500">

                        Total Alumni

                    </p>

                    <h2 class="text-4xl font-black text-red-600 mt-2">

                        <?= $total ?>

                    </h2>

                </div>



                <div class="glass p-6 rounded-3xl shadow-xl">

                    <p class="text-gray-500">

                        Total User

                    </p>

                    <h2 class="text-4xl font-black text-blue-600 mt-2">

                        <?= $userTotal ?>

                    </h2>

                </div>



                <div class="glass p-6 rounded-3xl shadow-xl">

                    <p class="text-gray-500">

                        Hak Akses

                    </p>

                    <h2 class="text-2xl font-bold text-green-600 mt-2">

                        Super Admin

                    </h2>

                </div>

            </div>



            <!-- TABEL -->

            <div class="glass rounded-[35px] overflow-hidden shadow-2xl">

                <div class="bg-red-600 p-5 text-white flex justify-between items-center">

                    <h2 class="font-bold text-xl">

                        Kelola Data Alumni

                    </h2>


                    <span class="bg-white text-red-600 px-4 py-2 rounded-full text-sm font-bold">

                        <?= $total ?> Data

                    </span>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr class="bg-red-50">

                                <th class="p-5">
                                    Nama
                                </th>

                                <th class="p-5 text-center">
                                    Angkatan
                                </th>

                                <th class="p-5">
                                    Jurusan
                                </th>

                                <th class="p-5 text-center">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php if (mysqli_num_rows($data) > 0) { ?>

                            <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                            <tr class="border-b hover:bg-red-50 transition">

                                <td class="p-5 font-semibold">

                                    <?= htmlspecialchars($row['nama']) ?>

                                </td>


                                <td class="p-5 text-center">

                                    <span class="bg-red-100 text-red-600 px-4 py-2 rounded-xl">

                                        <?= htmlspecialchars($row['angkatan']) ?>

                                    </span>

                                </td>


                                <td class="p-5">

                                    <?= htmlspecialchars($row['jurusan']) ?>

                                </td>


                                <td class="p-5">

                                    <div class="flex justify-center gap-2">

                                        <a href="edit.php?id=<?= $row['id_alumni']; ?>"
                                            class="bg-yellow-500 text-white px-4 py-2 rounded-xl hover:bg-yellow-600 transition">

                                            Edit

                                        </a>


                                        <a href="hapus.php?id=<?= $row['id_alumni']; ?>"
                                            onclick="return confirm('Yakin hapus data?')"
                                            class="bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700 transition">

                                            Hapus

                                        </a>

                                    </div>

                                </td>

                            </tr>

                            <?php } ?>

                            <?php } else { ?>

                            <tr>

                                <td colspan="4" class="p-16 text-center text-gray-500">

                                    Data tidak ditemukan

                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <footer class="text-center text-white mt-8">

                © 2026 | Reihan Firmansyah

            </footer>

        </div>

    </div>

</body>

</html>