<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if ($action == 'delete' && $id > 0) {
    // Hapus absensi
    $query = "DELETE FROM absensi WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/absensi.php?success=dihapus');
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header('Location: ../pages/absensi.php');
}
exit();
