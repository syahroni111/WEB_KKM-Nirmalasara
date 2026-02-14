<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

$id = $_GET['id'] ?? 0;

// Ambil data jadwal yang akan diedit
$query = "SELECT * FROM jadwal WHERE id = $id";
$result = mysqli_query($conn, $query);
$jadwal = mysqli_fetch_assoc($result);

if (!$jadwal) {
    header('Location: ../pages/jadwal.php');
    exit();
}

// Ambil daftar anggota
$query_anggota = "SELECT nama FROM struktur ORDER BY nama";
$result_anggota = mysqli_query($conn, $query_anggota);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $kegiatan = mysqli_real_escape_string($conn, $_POST['kegiatan']);
    $penanggung_jawab = mysqli_real_escape_string($conn, $_POST['penanggung_jawab']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "UPDATE jadwal SET 
              tanggal = '$tanggal', 
              waktu = '$waktu', 
              kegiatan = '$kegiatan', 
              penanggung_jawab = '$penanggung_jawab', 
              lokasi = '$lokasi', 
              keterangan = '$keterangan'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/jadwal.php?success=diupdate');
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
    <title>Edit Jadwal - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-calendar-edit"></i> Edit Jadwal Kegiatan</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/jadwal.php">Jadwal</a> /</li>
                    <li class="breadcrumb-item active">Edit Jadwal</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Edit Jadwal Kegiatan</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-col">
                                <label for="tanggal"><i class="fas fa-calendar-day"></i> Tanggal Kegiatan</label>
                                <input type="date"
                                    id="tanggal"
                                    name="tanggal"
                                    class="form-control"
                                    value="<?php echo $jadwal['tanggal']; ?>"
                                    min="2025-12-23"
                                    max="2026-02-04"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="waktu"><i class="fas fa-clock"></i> Waktu Kegiatan</label>
                                <input type="time"
                                    id="waktu"
                                    name="waktu"
                                    class="form-control"
                                    value="<?php echo date('H:i', strtotime($jadwal['waktu'])); ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="kegiatan"><i class="fas fa-tasks"></i> Nama Kegiatan</label>
                                <input type="text"
                                    id="kegiatan"
                                    name="kegiatan"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($jadwal['kegiatan']); ?>"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="penanggung_jawab"><i class="fas fa-user-check"></i> Penanggung Jawab</label>
                                <input type="text"
                                    id="penanggung_jawab"
                                    name="penanggung_jawab"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($jadwal['penanggung_jawab']); ?>"
                                    list="anggota-list"
                                    required>
                                <datalist id="anggota-list">
                                    <?php while ($anggota = mysqli_fetch_assoc($result_anggota)): ?>
                                        <option value="<?php echo htmlspecialchars($anggota['nama']); ?>">
                                        <?php endwhile; ?>
                                </datalist>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="lokasi"><i class="fas fa-map-marker-alt"></i> Lokasi Kegiatan</label>
                                <input type="text"
                                    id="lokasi"
                                    name="lokasi"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($jadwal['lokasi']); ?>"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="keterangan"><i class="fas fa-sticky-note"></i> Keterangan</label>
                                <input type="text"
                                    id="keterangan"
                                    name="keterangan"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($jadwal['keterangan']); ?>">
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="../pages/jadwal.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <a href="../proses/proses_jadwal.php?action=delete&id=<?php echo $id; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin hapus jadwal ini?')">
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