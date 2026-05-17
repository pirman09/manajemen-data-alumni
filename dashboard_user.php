<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

$user_query = mysqli_query(
    $koneksi,
    "SELECT * FROM users WHERE user_id='$id'"
);

$user = mysqli_fetch_assoc($user_query);


// PENCARIAN
$keyword = "";

if (isset($_GET['cari'])) {

    $keyword = mysqli_real_escape_string(
        $koneksi,
        $_GET['keyword']
    );

    $query_alumni = "SELECT * FROM alumni
    WHERE nama LIKE '%$keyword%'
    OR jurusan LIKE '%$keyword%'
    OR angkatan LIKE '%$keyword%'";

} else {

    $query_alumni = "SELECT * FROM alumni";

}

$data = mysqli_query(
    $koneksi,
    $query_alumni
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Dashboard Alumni
    </title>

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

        .bg-glass {

            background: rgba(255, 255, 255, .80);

            backdrop-filter: blur(10px);

            border: 1px solid rgba(255, 255, 255, .2);

        }

        .table-header {

            background: rgba(220, 38, 38, .95);

        }
    </style>

</head>

<body>

    <div class="overlay">

        <div class="max-w-7xl mx-auto px-6 py-8">


            <!-- HERO -->

            <div class="bg-glass rounded-[35px] p-8 shadow-2xl mb-8">

                <div class="grid md:grid-cols-2 gap-8 items-center">

                    <div>

                        <p class="text-red-600 font-bold tracking-widest">

                            SISTEM MANAJEMEN ALUMNI

                        </p>

                        <h1 class="text-5xl font-black text-gray-800 mt-3 leading-tight">

                            Halo,

                            <span class="text-red-600">

                                <?= htmlspecialchars($user['username']); ?>

                            </span>

                            👋

                        </h1>

                        <p class="text-gray-700 mt-5 text-lg">

                            Selamat datang kembali di sistem alumni sekolah.
                            Cari data alumni dan lihat informasi teman sekolah dengan mudah.

                        </p>


                        <div class="mt-8">

                            <a href="logout.php"
                                class="bg-red-600 text-white px-8 py-3 rounded-2xl shadow-lg hover:bg-red-700 hover:scale-105 transition">

                                Logout

                            </a>

                        </div>

                    </div>


                    <div class="hidden md:flex justify-center">

                        <img src="telkom.png" class="w-72 drop-shadow-2xl">

                    </div>

                </div>

            </div>


            <!-- SEARCH -->

            <div class="bg-glass rounded-3xl p-5 shadow-xl mb-8">

                <form method="GET">

                    <div class="flex flex-col md:flex-row gap-3">

                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword); ?>"
                            placeholder="Cari nama, jurusan, atau angkatan..."
                            class="flex-1 p-4 rounded-2xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-red-500">


                        <button type="submit" name="cari"
                            class="bg-red-600 text-white px-8 py-4 rounded-2xl hover:bg-red-700 transition">

                            Cari

                        </button>


                        <?php if (isset($_GET['cari'])): ?>

                            <a href="dashboard_user.php"
                                class="bg-gray-100 px-6 py-4 rounded-2xl text-center hover:bg-gray-200">

                                Reset

                            </a>

                        <?php endif; ?>

                    </div>

                </form>

            </div>


            <!-- TABEL -->

            <div class="bg-glass rounded-[35px] overflow-hidden shadow-2xl">

                <div class="table-header text-white p-5">

                    <h2 class="font-bold text-xl">

                        Database Alumni

                    </h2>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>

                            <tr class="bg-white/30 text-gray-800">

                                <th class="p-5 font-bold">
                                    Nama Lengkap
                                </th>

                                <th class="p-5 text-center font-bold">
                                    Angkatan
                                </th>

                                <th class="p-5 font-bold">
                                    Jurusan
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($data) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                                    <tr class="border-b border-white/30 hover:bg-white/30 transition">

                                        <td class="p-5 font-bold">

                                            <?= htmlspecialchars($row['nama']); ?>

                                        </td>

                                        <td class="p-5 text-center">

                                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-xl font-semibold">

                                                <?= htmlspecialchars($row['angkatan']); ?>

                                            </span>

                                        </td>

                                        <td class="p-5 text-red-700 font-semibold">

                                            <?= htmlspecialchars($row['jurusan']); ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="3" class="p-16 text-center text-gray-600">

                                        Tidak ada data ditemukan

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <p class="text-center text-white mt-8">

                © 2026 | Reihan Firmansyah

            </p>

        </div>

    </div>

</body>

</html>