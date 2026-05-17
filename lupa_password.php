<?php
session_start();
include 'koneksi.php';

if (isset($_POST['cek'])) {

    $username = trim($_POST['username']);

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT user_id,username 
        FROM users 
        WHERE username=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $username
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);

        $_SESSION['reset_user'] = $data['user_id'];

        header("Location: reset_password.php");
        exit;

    } else {

        $error = "Username tidak ditemukan!";

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>Lupa Password</title>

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

        <div class="glass w-96 p-8 rounded-[30px] shadow-2xl">

            <div class="text-center">

                <img src="telkom.png" class="w-24 mx-auto">

                <h2 class="text-3xl font-black mt-4">

                    Lupa <span class="text-red-600">Password</span>

                </h2>

                <p class="text-gray-500 mt-2">

                    Masukkan username akun

                </p>

            </div>


            <?php if (isset($error)) { ?>

                <div class="bg-red-100 text-red-600 p-3 rounded-xl text-center mt-5">

                    <?= $error ?>

                </div>

            <?php } ?>


            <form method="POST" class="mt-6">

                <input type="text" name="username" placeholder="Masukkan username" required
                    class="w-full px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">


                <button type="submit" name="cek"
                    class="w-full mt-5 bg-red-600 text-white py-3 rounded-2xl font-bold hover:bg-red-700 transition">

                    Lanjut

                </button>

            </form>


            <a href="login.php" class="block text-center mt-5 text-gray-500 hover:text-red-600">

                Kembali ke Login

            </a>

        </div>

    </div>

</body>

</html>