<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    $query = "INSERT INTO pengumuman (judul, isi, kategori, penulis) 
              VALUES ('$judul', '$isi', '$kategori', 'Admin KKN')";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/pengumuman.php?success=ditambahkan');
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
    <title>Tambah Pengumuman - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-bullhorn"></i> Tambah Pengumuman Baru</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/pengumuman.php">Pengumuman</a> /</li>
                    <li class="breadcrumb-item active">Tambah Baru</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Form Pengumuman</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="judul"><i class="fas fa-heading"></i> Judul Pengumuman</label>
                            <input type="text"
                                id="judul"
                                name="judul"
                                class="form-control"
                                placeholder="Masukkan judul pengumuman"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="kategori"><i class="fas fa-tag"></i> Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="info">📢 Informasi Umum</option>
                                <option value="penting">⚠️ Penting/Mendesak</option>
                                <option value="rapat">👥 Rapat/Koordinasi</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="isi"><i class="fas fa-file-alt"></i> Isi Pengumuman</label>
                            <textarea id="isi"
                                name="isi"
                                class="form-control"
                                rows="8"
                                placeholder="Tulis isi pengumuman di sini..."
                                required></textarea>
                            <small style="color: #858796;">
                                <i class="fas fa-info-circle"></i> Gunakan enter untuk paragraf baru
                            </small>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane"></i> Publikasikan Pengumuman
                            </button>
                            <a href="../pages/pengumuman.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>