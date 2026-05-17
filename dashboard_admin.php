<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// HANYA ADMIN
if ($_SESSION['role'] != 'admin') {
    echo "Akses ditolak!";
    exit;
}


// SEARCH
$keyword_val = "";

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {

    $keyword_val = $_GET['keyword'];

    $keyword = "%" . $keyword_val . "%";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM alumni
WHERE id_alumni LIKE ?
OR nama LIKE ?
OR jurusan LIKE ?
OR angkatan LIKE ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $keyword,
        $keyword,
        $keyword,
        $keyword
    );

    mysqli_stmt_execute($stmt);

    $data = mysqli_stmt_get_result($stmt);

} else {

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM alumni"
    );

}

$total = mysqli_num_rows($data);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>
        Dashboard Admin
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

        .glass {

            background: rgba(255, 255, 255, .83);

            backdrop-filter: blur(10px);

            border: 1px solid rgba(255, 255, 255, .3);

        }
    </style>

</head>

<body>

    <div class="overlay">

        <div class="max-w-7xl mx-auto px-6 py-8">


            <!-- HEADER -->

            <div class="glass rounded-[35px] p-8 shadow-2xl mb-8">

                <div class="grid md:grid-cols-2 items-center gap-8">

                    <div>

                        <p class="text-red-600 font-bold tracking-widest">

                            ADMIN PANEL

                        </p>

                        <h1 class="text-5xl font-black text-gray-800 mt-3">

                            Dashboard Admin

                        </h1>

                        <p class="text-gray-700 mt-4 text-lg">

                            Kelola data alumni, edit informasi, dan pantau database sekolah.

                        </p>


                        <div class="flex flex-wrap gap-4 mt-7">

                            <a href="tambah.php"
                                class="bg-green-600 text-white px-7 py-3 rounded-2xl shadow-lg hover:scale-105 hover:bg-green-700 transition">

                                + Tambah Data

                            </a>


                            <a href="logout.php"
                                class="bg-red-600 text-white px-7 py-3 rounded-2xl shadow-lg hover:scale-105 hover:bg-red-700 transition">

                                Logout

                            </a>

                        </div>

                    </div>


                    <div class="hidden md:flex justify-center">

                        <img src="telkom.png" class="w-72 drop-shadow-2xl">

                    </div>

                </div>

            </div>



            <!-- CARD TOTAL -->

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
                        Total Jurusan
                    </p>

                    <h2 class="text-2xl font-bold text-red-600 mt-2">
                        4
                    </h2>
                </div>

                <div class="glass p-6 rounded-3xl shadow-xl">

                    <p class="text-gray-500">
                        Role
                    </p>

                    <h2 class="text-2xl font-bold text-red-600 mt-2">

                        Administrator

                    </h2>

                </div>

            </div>



            <!-- SEARCH -->

            <div class="glass rounded-3xl p-5 shadow-xl mb-8">

                <form method="GET">

                    <div class="flex flex-col md:flex-row gap-3">

                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword_val) ?>"
                            placeholder="Cari nama, jurusan, angkatan..."
                            class="flex-1 p-4 rounded-2xl bg-white border focus:outline-none focus:ring-2 focus:ring-red-500">


                        <button class="bg-red-600 text-white px-8 py-4 rounded-2xl hover:bg-red-700">

                            Cari

                        </button>

                        <?php if (isset($_GET['keyword'])): ?>

                            <a href="dashboard_admin.php" class="bg-gray-100 px-6 py-4 rounded-2xl">

                                Reset

                            </a>

                        <?php endif; ?>

                    </div>

                </form>

            </div>



            <!-- TABEL -->

            <div class="glass rounded-[35px] overflow-hidden shadow-2xl">

                <div class="bg-red-600 p-5 text-white">

                    <h2 class="font-bold text-xl">

                        Kelola Data Alumni

                    </h2>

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

                            <?php if (mysqli_num_rows($data) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                                    <tr class="border-b hover:bg-red-50 transition">

                                        <td class="p-5 font-semibold">

                                            <?= htmlspecialchars($row['nama']) ?>

                                        </td>

                                        <td class="p-5 text-center">

                                            <span class="bg-red-100 text-red-600 px-3 py-2 rounded-xl">

                                                <?= htmlspecialchars($row['angkatan']) ?>

                                            </span>

                                        </td>

                                        <td class="p-5">

                                            <?= htmlspecialchars($row['jurusan']) ?>

                                        </td>

                                        <td class="p-5 text-center">

                                            <a href="edit.php?id=<?= $row['id_alumni'] ?>"
                                                class="bg-yellow-500 text-white px-5 py-2 rounded-xl hover:bg-yellow-600">

                                                Edit

                                            </a>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="4" class="p-16 text-center text-gray-500">

                                        Data tidak ditemukan

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <footer class="text-center text-white mt-8">

                © 2026 | Admin Manajemen Alumni

            </footer>

        </div>

    </div>

</body>

</html>