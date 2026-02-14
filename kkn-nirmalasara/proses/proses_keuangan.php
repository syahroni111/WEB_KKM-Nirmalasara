<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if ($action == 'delete' && $id > 0) {
    // Ambil saldo sebelum transaksi
    $query_saldo = "SELECT COALESCE(SUM(masuk - keluar), 0) as saldo_sebelum 
                   FROM keuangan 
                   WHERE id < $id";
    $result_saldo = mysqli_query($conn, $query_saldo);
    $saldo_sebelum = mysqli_fetch_assoc($result_saldo)['saldo_sebelum'];

    // Hapus transaksi
    $query = "DELETE FROM keuangan WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        // Update saldo untuk transaksi setelahnya
        $query_update_saldo = "UPDATE keuangan k1
                              JOIN (
                                  SELECT id, 
                                         @running_saldo := @running_saldo + masuk - keluar as new_saldo
                                  FROM keuangan, 
                                  (SELECT @running_saldo := $saldo_sebelum) vars
                                  WHERE id > $id
                                  ORDER BY id
                              ) k2 ON k1.id = k2.id
                              SET k1.saldo = k2.new_saldo";
        mysqli_query($conn, $query_update_saldo);

        header('Location: ../pages/keuangan.php?success=dihapus');
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header('Location: ../pages/keuangan.php');
}
exit();
