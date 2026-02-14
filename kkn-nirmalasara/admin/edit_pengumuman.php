<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

$id = $_GET['id'] ?? 0;

// Ambil data pengumuman yang akan diedit
$query = "SELECT * FROM pengumuman WHERE id = $id";
$result = mysqli_query($conn, $query);
$pengumuman = mysqli_fetch_assoc($result);

if (!$pengumuman) {
    header('Location: ../pages/pengumuman.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    $query = "UPDATE pengumuman SET 
              judul = '$judul', 
              isi = '$isi', 
              kategori = '$kategori'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/pengumuman.php?success=diupdate');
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
    <title>Edit Pengumuman - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-edit"></i> Edit Pengumuman</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/pengumuman.php">Pengumuman</a> /</li>
                    <li class="breadcrumb-item active">Edit Pengumuman</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-pen"></i> Edit Pengumuman</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="judul"><i class="fas fa-heading"></i> Judul Pengumuman</label>
                            <input type="text"
                                id="judul"
                                name="judul"
                                class="form-control"
                                value="<?php echo htmlspecialchars($pengumuman['judul']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="kategori"><i class="fas fa-tag"></i> Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="info" <?php echo $pengumuman['kategori'] == 'info' ? 'selected' : ''; ?>>📢 Informasi Umum</option>
                                <option value="penting" <?php echo $pengumuman['kategori'] == 'penting' ? 'selected' : ''; ?>>⚠️ Penting/Mendesak</option>
                                <option value="rapat" <?php echo $pengumuman['kategori'] == 'rapat' ? 'selected' : ''; ?>>👥 Rapat/Koordinasi</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="isi"><i class="fas fa-file-alt"></i> Isi Pengumuman</label>
                            <textarea id="isi"
                                name="isi"
                                class="form-control"
                                rows="8"
                                required><?php echo htmlspecialchars($pengumuman['isi']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Info:</label>
                            <div style="padding: 10px; background: #f8f9fc; border-radius: 5px;">
                                <p><i class="far fa-calendar"></i> Dibuat: <?php echo date('d/m/Y H:i', strtotime($pengumuman['tanggal'])); ?></p>
                                <p><i class="fas fa-user"></i> Penulis: <?php echo htmlspecialchars($pengumuman['penulis']); ?></p>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="../pages/pengumuman.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <a href="../proses/proses_pengumuman.php?action=delete&id=<?php echo $id; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin hapus pengumuman ini?')">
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