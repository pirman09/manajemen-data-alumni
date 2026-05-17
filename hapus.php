<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Hanya admin / superadmin
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    echo "Akses ditolak!";
    exit;
}

// Cek ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID tidak valid!";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Hapus data
$query = mysqli_query(
    $koneksi,
    "DELETE FROM alumni WHERE id_alumni='$id'"
);

if (!$query) {
    die("Gagal hapus: " . mysqli_error($koneksi));
}

// Redirect sesuai role
if ($_SESSION['role'] == 'superadmin') {

    header("Location: /manajemen-data-alumni/dashboard_superadmin.php");

} else {

    header("Location: /manajemen-data-alumni/dashboard_admin.php");

}

exit;
?>