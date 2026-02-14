<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

$id = $_GET['id'] ?? 0;

// Ambil data anggota yang akan diedit
$query = "SELECT * FROM struktur WHERE id = $id";
$result = mysqli_query($conn, $query);
$anggota = mysqli_fetch_assoc($result);

if (!$anggota) {
    header('Location: ../pages/struktur.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $divisi = mysqli_real_escape_string($conn, $_POST['divisi']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $query = "UPDATE struktur SET 
              nama = '$nama', 
              jabatan = '$jabatan', 
              divisi = '$divisi', 
              nim = '$nim', 
              no_hp = '$no_hp'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/struktur.php?success=diupdate');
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
    <title>Edit Anggota - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-user-edit"></i> Edit Data Anggota</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/struktur.php">Struktur</a> /</li>
                    <li class="breadcrumb-item active">Edit Anggota</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-cog"></i> Edit Data <?php echo htmlspecialchars($anggota['nama']); ?></h3>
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
                                    value="<?php echo htmlspecialchars($anggota['nama']); ?>"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="nim"><i class="fas fa-id-badge"></i> NIM</label>
                                <input type="text"
                                    id="nim"
                                    name="nim"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($anggota['nim']); ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="jabatan"><i class="fas fa-user-tag"></i> Jabatan</label>
                                <select id="jabatan" name="jabatan" class="form-control" required>
                                    <option value="Ketua" <?php echo $anggota['jabatan'] == 'Ketua' ? 'selected' : ''; ?>>Ketua Kelompok</option>
                                    <option value="Sekretaris" <?php echo $anggota['jabatan'] == 'Sekretaris' ? 'selected' : ''; ?>>Sekretaris</option>
                                    <option value="Bendahara" <?php echo $anggota['jabatan'] == 'Bendahara' ? 'selected' : ''; ?>>Bendahara</option>
                                    <option value="Anggota" <?php echo $anggota['jabatan'] == 'Anggota' ? 'selected' : ''; ?>>Anggota</option>
                                </select>
                            </div>

                            <div class="form-col">
                                <label for="divisi"><i class="fas fa-users"></i> Divisi</label>
                                <select id="divisi" name="divisi" class="form-control" required>
                                    <option value="Koordinator" <?php echo $anggota['divisi'] == 'Koordinator' ? 'selected' : ''; ?>>Koordinator</option>
                                    <option value="Pendidikan" <?php echo $anggota['divisi'] == 'Pendidikan' ? 'selected' : ''; ?>>Pendidikan</option>
                                    <option value="Kesehatan" <?php echo $anggota['divisi'] == 'Kesehatan' ? 'selected' : ''; ?>>Kesehatan</option>
                                    <option value="Lingkungan" <?php echo $anggota['divisi'] == 'Lingkungan' ? 'selected' : ''; ?>>Lingkungan</option>
                                    <option value="Ekonomi" <?php echo $anggota['divisi'] == 'Ekonomi' ? 'selected' : ''; ?>>Ekonomi</option>
                                    <option value="Humas" <?php echo $anggota['divisi'] == 'Humas' ? 'selected' : ''; ?>>Humas</option>
                                    <option value="Lainnya" <?php echo $anggota['divisi'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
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
                                    value="<?php echo htmlspecialchars($anggota['no_hp']); ?>"
                                    required>
                                <small style="color: #858796;">
                                    Format: 6281234567890
                                </small>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="../pages/struktur.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <a href="../proses/proses_struktur.php?action=delete&id=<?php echo $id; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin hapus anggota ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info WhatsApp -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fab fa-whatsapp"></i> Test WhatsApp</h3>
                </div>
                <div class="card-body">
                    <p>Test kirim WhatsApp ke <?php echo htmlspecialchars($anggota['nama']); ?>:</p>
                    <?php
                    $whatsapp_number = $anggota['no_hp'];
                    if (substr($whatsapp_number, 0, 2) != '62') {
                        $whatsapp_number = '62' . substr($whatsapp_number, 1);
                    }
                    ?>
                    <a href="https://wa.me/<?php echo $whatsapp_number; ?>?text=Halo%20<?php echo urlencode($anggota['nama']); ?>%2C%20ini%20pesan%20dari%20website%20KKN%20Nirmalasara%2070"
                        target="_blank"
                        class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Kirim WhatsApp Test
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>