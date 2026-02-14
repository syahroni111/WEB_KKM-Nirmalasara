<?php
session_start();

// Cek apakah user sudah login
function isLoggedIn()
{
    return isset($_SESSION['role']);
}

// Cek apakah user adalah admin
function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Cek apakah user adalah tamu
function isGuest()
{
    return isset($_SESSION['role']) && $_SESSION['role'] == 'tamu';
}

// Redirect jika belum login
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}

// Redirect jika bukan admin
function requireAdmin()
{
    if (!isAdmin()) {
        header('Location: ../dashboard.php');
        exit();
    }
}
