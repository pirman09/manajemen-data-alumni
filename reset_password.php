<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['reset_user'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['reset_user'];

if (isset($_POST['ubah'])) {

    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password != $confirm) {

        $error = "Konfirmasi password tidak cocok!";

    } else {

        $password_hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        mysqli_query(
            $koneksi,
            "UPDATE users
            SET password='$password_hash'
            WHERE user_id='$id'"
        );

        unset($_SESSION['reset_user']);

        $success = "Password berhasil diubah";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>Reset Password</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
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

        <div class="glass w-full max-w-md p-8 rounded-[35px] shadow-2xl">

            <div class="text-center">

                <img src="telkom.png" class="w-24 mx-auto">

                <h2 class="text-3xl font-black mt-4">

                    Reset <span class="text-red-600">

                        Password

                    </span>

                </h2>

                <p class="text-gray-500 mt-2">

                    Masukkan password baru akun Anda

                </p>

            </div>


            <?php if (isset($error)) { ?>

                <div class="bg-red-100 text-red-600 p-3 rounded-2xl mt-5 text-center">

                    <?= $error ?>

                </div>

            <?php } ?>


            <?php if (isset($success)) { ?>

                <div class="bg-green-100 text-green-600 p-3 rounded-2xl mt-5 text-center">

                    <?= $success ?>

                    <br><br>

                    <a href="login.php" class="bg-green-600 text-white px-5 py-2 rounded-xl hover:bg-green-700">

                        Login Sekarang

                    </a>

                </div>

            <?php } ?>


            <form method="POST" class="mt-6 space-y-5">

                <div>

                    <label class="font-semibold text-gray-700">

                        Password Baru

                    </label>

                    <input type="password" name="password" required placeholder="Masukkan password baru"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>


                <div>

                    <label class="font-semibold text-gray-700">

                        Konfirmasi Password

                    </label>

                    <input type="password" name="confirm" required placeholder="Konfirmasi password"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>


                <button type="submit" name="ubah"
                    class="w-full bg-red-600 text-white py-3 rounded-2xl font-bold hover:bg-red-700 transition hover:scale-[1.02]">

                    Ubah Password

                </button>

            </form>


            <div class="text-center mt-5">

                <a href="login.php" class="text-gray-500 hover:text-red-600">

                    Kembali ke Login

                </a>

            </div>

        </div>

    </div>

</body>

</html>