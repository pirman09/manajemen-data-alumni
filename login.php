<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string(
        $koneksi,
        $_POST['username']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users
        WHERE username='$username'"
    );

    $user = mysqli_fetch_assoc($query);

    if ($user) {

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "superadmin") {

                header("Location: dashboard_superadmin.php");

            } elseif ($user['role'] == "admin") {

                header("Location: dashboard_admin.php");

            } else {

                header("Location: dashboard_user.php");

            }

            exit;

        } else {

            $error = "Password salah!";

        }

    } else {

        $error = "User tidak ditemukan!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>Login Alumni</title>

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

                <h1 class="text-3xl font-black mt-4">

                    <span class="text-red-600">

                        Alumni

                    </span>

                    Management

                </h1>

                <p class="text-gray-500 mt-2">

                    Sistem Manajemen Data Alumni

                </p>

            </div>


            <?php if (isset($error)) { ?>

                <div class="bg-red-100 text-red-600 p-3 rounded-2xl mt-5 text-center">

                    <?= $error ?>

                </div>

            <?php } ?>


            <form method="POST" class="space-y-5 mt-6">

                <div>

                    <label class="font-semibold text-gray-700">

                        Username

                    </label>

                    <input type="text" name="username" required placeholder="Masukkan username"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>


                <div>

                    <label class="font-semibold text-gray-700">

                        Password

                    </label>

                    <input type="password" name="password" required placeholder="Masukkan password"
                        class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                </div>


                <div class="flex justify-end">

                    <a href="lupa_password.php" class="text-sm text-red-500 hover:text-red-700">

                        Lupa Password?

                    </a>

                </div>


                <button type="submit" name="login"
                    class="w-full bg-red-600 text-white py-3 rounded-2xl font-bold hover:bg-red-700 transition hover:scale-[1.02]">

                    Login

                </button>

            </form>


            <div class="text-center mt-6">

                <p class="text-gray-500">

                    Belum punya akun?

                    <a href="register.php" class="text-red-600 font-bold hover:underline">

                        Daftar

                    </a>

                </p>

            </div>


            <p class="text-center text-gray-400 mt-6 text-sm">

                © 2026 | Reihan Firmansyah

            </p>

        </div>

    </div>

</body>

</html>