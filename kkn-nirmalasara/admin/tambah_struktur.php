<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $divisi = mysqli_real_escape_string($conn, $_POST['divisi']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $query = "INSERT INTO struktur (nama, jabatan, divisi, nim, no_hp) 
              VALUES ('$nama', '$jabatan', '$divisi', '$nim', '$no_hp')";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/struktur.php?success=ditambahkan');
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
    <title>Tambah Anggota - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-user-plus"></i> Tambah Anggota Struktur</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/struktur.php">Struktur</a> /</li>
                    <li class="breadcrumb-item active">Tambah Anggota</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-id-card"></i> Form Data Anggota</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-col">
                                <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                                <input type="text"
                                    id="nama"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan nama lengkap"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="nim"><i class="fas fa-id-badge"></i> NIM</label>
                                <input type="text"
                                    id="nim"
                                    name="nim"
                                    class="form-control"
                                    placeholder="Contoh: 12345678"
                                    required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="jabatan"><i class="fas fa-user-tag"></i> Jabatan</label>
                                <select id="jabatan" name="jabatan" class="form-control" required>
                                    <option value="">Pilih Jabatan</option>
                                    <option value="Ketua">Ketua Kelompok</option>
                                    <option value="Sekretaris">Sekretaris</option>
                                    <option value="Bendahara">Bendahara</option>
                                    <option value="Anggota">Anggota</option>
                                </select>
                            </div>

                            <div class="form-col">
                                <label for="divisi"><i class="fas fa-users"></i> Divisi</label>
                                <select id="divisi" name="divisi" class="form-control" required>
                                    <option value="">Pilih Divisi</option>
                                    <option value="Koordinator">Koordinator</option>
                                    <option value="Pendidikan">Pendidikan</option>
                                    <option value="Kesehatan">Kesehatan</option>
                                    <option value="Lingkungan">Lingkungan</option>
                                    <option value="Ekonomi">Ekonomi</option>
                                    <option value="Humas">Humas</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="no_hp"><i class="fas fa-phone"></i> Nomor WhatsApp</label>
                                <input type="text"
                                    id="no_hp"
                                    name="no_hp"
                                    class="form-control"
                                    placeholder="Contoh: 081234567890"
                                    required>
                                <small style="color: #858796;">
                                    <i class="fas fa-info-circle"></i> Nomor untuk kontak WhatsApp
                                </small>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-user-plus"></i> Tambah Anggota
                            </button>
                            <a href="../pages/struktur.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Petunjuk -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-info-circle"></i> Petunjuk Pengisian</h3>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div style="padding: 15px; background: #e6f3ff; border-radius: 5px;">
                            <h4 style="color: #4e73df; margin-bottom: 10px;">🛡️ Koordinator</h4>
                            <p style="margin: 0; color: #5a5c69;">Ketua, Sekretaris, Bendahara</p>
                        </div>

                        <div style="padding: 15px; background: #d1f7e3; border-radius: 5px;">
                            <h4 style="color: #1cc88a; margin-bottom: 10px;">📚 Pendidikan</h4>
                            <p style="margin: 0; color: #5a5c69;">Program mengajar, bimbel, pelatihan</p>
                        </div>

                        <div style="padding: 15px; background: #fff8e1; border-radius: 5px;">
                            <h4 style="color: #f6c23e; margin-bottom: 10px;">🏥 Kesehatan</h4>
                            <p style="margin: 0; color: #5a5c69;">Posyandu, pemeriksaan kesehatan, sosialisasi</p>
                        </div>

                        <div style="padding: 15px; background: #e6f9ff; border-radius: 5px;">
                            <h4 style="color: #36b9cc; margin-bottom: 10px;">🌳 Lingkungan</h4>
                            <p style="margin: 0; color: #5a5c69;">Kebersihan, penghijauan, pengelolaan sampah</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Auto format nomor HP
        document.getElementById('no_hp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                value = '62' + value.substring(1);
            }
            e.target.value = value;
        });
    </script>
</body>

</html>