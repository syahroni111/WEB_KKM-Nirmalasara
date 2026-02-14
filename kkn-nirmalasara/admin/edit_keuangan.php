<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

$id = $_GET['id'] ?? 0;

// Ambil data transaksi
$query = "SELECT * FROM keuangan WHERE id = $id";
$result = mysqli_query($conn, $query);
$transaksi = mysqli_fetch_assoc($result);

if (!$transaksi) {
    header('Location: ../pages/keuangan.php');
    exit();
}

// Hitung saldo sebelum transaksi ini
$query_saldo_sebelum = "SELECT COALESCE(SUM(masuk - keluar), 0) as saldo_sebelum 
                       FROM keuangan 
                       WHERE id < $id";
$result_saldo_sebelum = mysqli_query($conn, $query_saldo_sebelum);
$saldo_sebelum = mysqli_fetch_assoc($result_saldo_sebelum)['saldo_sebelum'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $divisi = mysqli_real_escape_string($conn, $_POST['divisi']);
    $masuk = floatval($_POST['masuk']);
    $keluar = floatval($_POST['keluar']);
    $bukti = mysqli_real_escape_string($conn, $_POST['bukti']);

    // Hitung saldo baru untuk transaksi ini
    $saldo_transaksi = $saldo_sebelum + $masuk - $keluar;

    $query = "UPDATE keuangan SET 
              tanggal = '$tanggal', 
              waktu = '$waktu', 
              keterangan = '$keterangan', 
              divisi = '$divisi', 
              masuk = $masuk, 
              keluar = $keluar, 
              saldo = $saldo_transaksi, 
              bukti = '$bukti'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        // Update saldo untuk transaksi setelahnya
        $query_update_saldo = "UPDATE keuangan k1
                              JOIN (
                                  SELECT id, 
                                         @running_saldo := @running_saldo + masuk - keluar as new_saldo
                                  FROM keuangan, 
                                  (SELECT @running_saldo := $saldo_sebelum) vars
                                  WHERE id >= $id
                                  ORDER BY id
                              ) k2 ON k1.id = k2.id
                              SET k1.saldo = k2.new_saldo";
        mysqli_query($conn, $query_update_saldo);

        header('Location: ../pages/keuangan.php?success=diupdate');
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-edit"></i> Edit Transaksi Keuangan</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/keuangan.php">Keuangan</a> /</li>
                    <li class="breadcrumb-item active">Edit Transaksi</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-money-bill-edit"></i> Edit Transaksi</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-col">
                                <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal</label>
                                <input type="date"
                                    id="tanggal"
                                    name="tanggal"
                                    class="form-control"
                                    value="<?php echo $transaksi['tanggal']; ?>"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="waktu"><i class="fas fa-clock"></i> Waktu</label>
                                <input type="time"
                                    id="waktu"
                                    name="waktu"
                                    class="form-control"
                                    value="<?php echo date('H:i', strtotime($transaksi['waktu'])); ?>"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="divisi"><i class="fas fa-users"></i> Divisi</label>
                                <select id="divisi" name="divisi" class="form-control" required>
                                    <option value="Koordinator" <?php echo $transaksi['divisi'] == 'Koordinator' ? 'selected' : ''; ?>>Koordinator</option>
                                    <option value="PDD" <?php echo $transaksi['divisi'] == 'PDD' ? 'selected' : ''; ?>>PDD</option>
                                    <option value="Humas" <?php echo $transaksi['divisi'] == 'Humas' ? 'selected' : ''; ?>>Humas</option>
                                    <option value="Acara" <?php echo $transaksi['divisi'] == 'Acara' ? 'selected' : ''; ?>>Acara</option>
                                    <option value="Pendidikan" <?php echo $transaksi['divisi'] == 'Pendidikan' ? 'selected' : ''; ?>>Pendidikan & Keagamaan</option>
                                    <option value="Umum" <?php echo $transaksi['divisi'] == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                                    <option value="Kas" <?php echo $transaksi['divisi'] == 'Kas' ? 'selected' : ''; ?>>Kas</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="keterangan"><i class="fas fa-sticky-note"></i> Keterangan</label>
                                <input type="text"
                                    id="keterangan"
                                    name="keterangan"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($transaksi['keterangan']); ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="masuk"><i class="fas fa-sign-in-alt"></i> Pemasukan (Rp)</label>
                                <input type="number"
                                    id="masuk"
                                    name="masuk"
                                    class="form-control"
                                    min="0"
                                    step="100"
                                    value="<?php echo $transaksi['masuk']; ?>">
                            </div>

                            <div class="form-col">
                                <label for="keluar"><i class="fas fa-sign-out-alt"></i> Pengeluaran (Rp)</label>
                                <input type="number"
                                    id="keluar"
                                    name="keluar"
                                    class="form-control"
                                    min="0"
                                    step="100"
                                    value="<?php echo $transaksi['keluar']; ?>">
                            </div>

                            <div class="form-col">
                                <label for="bukti"><i class="fas fa-receipt"></i> Bukti/No. Kwitansi</label>
                                <input type="text"
                                    id="bukti"
                                    name="bukti"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($transaksi['bukti']); ?>">
                            </div>
                        </div>

                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fc; border-radius: 5px;">
                            <h4 style="color: #5a5c69; margin-bottom: 10px;">Informasi Transaksi</h4>
                            <div class="form-row">
                                <div class="form-col">
                                    <p><i class="fas fa-calendar-check"></i> Dibuat: <?php echo date('d/m/Y H:i', strtotime($transaksi['created_at'])); ?></p>
                                </div>
                                <div class="form-col">
                                    <p><i class="fas fa-user"></i> Oleh: <?php echo htmlspecialchars($transaksi['created_by']); ?></p>
                                </div>
                                <div class="form-col">
                                    <p><i class="fas fa-calculator"></i> Saldo Transaksi: Rp <?php echo number_format($transaksi['saldo'], 0, ',', '.'); ?></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="../pages/keuangan.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <a href="../proses/proses_keuangan.php?action=delete&id=<?php echo $id; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin hapus transaksi ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>