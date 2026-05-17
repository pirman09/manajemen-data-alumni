<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $angkatan = $_POST['angkatan'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';

    $username = mysqli_real_escape_string($koneksi, trim($username));
    $angkatan = mysqli_real_escape_string($koneksi, trim($angkatan));
    $jurusan = mysqli_real_escape_string($koneksi, trim($jurusan));

    if (empty($username) || empty($password) || empty($confirm) || empty($angkatan) || empty($jurusan)) {

        $error = "Semua field wajib diisi!";

    } elseif ($password !== $confirm) {

        $error = "Konfirmasi password tidak cocok!";

    } else {

        $cek = mysqli_query(
            $koneksi,
            "SELECT * FROM users WHERE username='$username'"
        );

        if (mysqli_num_rows($cek) > 0) {

            $error = "Username sudah digunakan!";

        } else {

            $password_hashed =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $insertUser = mysqli_query(
                $koneksi,
                "INSERT INTO users
                (username,password,role)

                VALUES

                (
                '$username',
                '$password_hashed',
                'user'
                )"
            );

            if ($insertUser) {

                $insertAlumni = mysqli_query(
                    $koneksi,
                    "INSERT INTO alumni
                    (nama,angkatan,jurusan)

                    VALUES

                    (
                    '$username',
                    '$angkatan',
                    '$jurusan'
                    )"
                );

                if ($insertAlumni) {

                    $success =
                        "Registrasi berhasil!";

                } else {

                    $error =
                        "Gagal simpan alumni";

                }

            } else {

                $error =
                    "Gagal simpan user";

            }

        }

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Register - Alumni
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-gradient-to-br from-red-700 via-red-500 to-white flex items-center justify-center p-6">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-[30px] shadow-2xl p-8">

            <div class="text-center mb-7">

                <div class="w-24 h-24 mx-auto bg-red-50 rounded-full shadow-md flex items-center justify-center">

                    <img src="telkom.png" class="w-16">

                </div>

                <h1 class="text-3xl font-bold text-gray-800 mt-4">
                    Daftar
                </h1>

                <p class="text-sm text-gray-500 mt-2">

                    Buat akun alumni baru

                </p>

            </div>


            <?php if (isset($error)) { ?>

            <div class="bg-red-100 border border-red-300 text-red-600 p-3 rounded-xl text-center mb-5">

                <?= $error ?>

            </div>

            <?php } ?>


            <?php if (isset($success)) { ?>

            <div class="bg-green-100 border border-green-300 text-green-600 p-3 rounded-xl text-center mb-5">

                <?= $success ?>

            </div>

            <?php } ?>


            <form method="POST" class="space-y-4">


                <div>

                    <label class="block text-sm text-gray-600 mb-2">

                        Username

                    </label>

                    <input type="text" name="username" required value="<?= htmlspecialchars($username ?? '') ?>"
                        placeholder="Masukkan username"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-400">

                </div>



                <div>

                    <label class="block text-sm text-gray-600 mb-2">

                        Password

                    </label>

                    <input type="password" name="password" required placeholder="Masukkan password"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-400">

                </div>



                <div>

                    <label class="block text-sm text-gray-600 mb-2">

                        Konfirmasi Password

                    </label>

                    <input type="password" name="confirm" required placeholder="Ulangi password"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-400">

                </div>



                <div>

                    <label class="block text-sm text-gray-600 mb-2">

                        Angkatan

                    </label>

                    <input type="text" name="angkatan" required placeholder="Contoh : 2026"
                        value="<?= htmlspecialchars($angkatan ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-400">

                </div>



                <div>

                    <label class="block text-sm text-gray-600 mb-2">

                        Jurusan

                    </label>

                    <select name="jurusan" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-400">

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



                <button type="submit" name="register"
                    class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:scale-[1.02] active:scale-95 transition">

                    Daftar

                </button>

            </form>


            <div class="text-center mt-6">

                <p class="text-gray-500 text-sm">

                    Sudah punya akun?

                    <a href="login.php" class="text-red-500 font-semibold hover:underline">

                        Login

                    </a>

                </p>

            </div>

        </div>

        <p class="text-center text-white mt-6 text-sm">

            © 2026 | Reihan Firmansyah

        </p>

    </div>

</body>

</html>