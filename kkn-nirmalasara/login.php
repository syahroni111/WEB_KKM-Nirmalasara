<?php
session_start();
require_once 'config/database.php';

if (isset($_POST['tamu'])) {
    // Login sebagai tamu
    $_SESSION['role'] = 'tamu';
    $_SESSION['username'] = 'Tamu KKN';
    $_SESSION['login_time'] = date('Y-m-d H:i:s');

    header('Location: dashboard.php');
    exit();
} else {
    // Login admin
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Credentials admin
    $admin_username = 'Nirmalasara';
    $admin_password = 'kkn70keren';

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'Admin KKN';
        $_SESSION['login_time'] = date('Y-m-d H:i:s');

        // Log aktivitas login
        $log = "Admin login pada " . date('d-m-Y H:i:s');
        // Bisa disimpan ke database jika perlu

        header('Location: dashboard.php');
        exit();
    } else {
        // Login gagal
        echo "<script>
            alert('Login gagal! Username atau password salah.');
            window.location.href = 'index.php';
        </script>";
        exit();
    }
}
