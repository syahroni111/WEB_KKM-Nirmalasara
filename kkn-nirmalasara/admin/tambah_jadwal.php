<?php
require_once '../config/auth.php';
requireAdmin();
require_once '../config/database.php';
include '../includes/mobile-nav.php';

// Ambil daftar anggota untuk dropdown
$query_anggota = "SELECT nama FROM struktur ORDER BY nama";
$result_anggota = mysqli_query($conn, $query_anggota);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $kegiatan = mysqli_real_escape_string($conn, $_POST['kegiatan']);
    $penanggung_jawab = mysqli_real_escape_string($conn, $_POST['penanggung_jawab']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO jadwal (tanggal, waktu, kegiatan, penanggung_jawab, lokasi, keterangan) 
              VALUES ('$tanggal', '$waktu', '$kegiatan', '$penanggung_jawab', '$lokasi', '$keterangan')";

    if (mysqli_query($conn, $query)) {
        header('Location: ../pages/jadwal.php?success=ditambahkan');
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
    <title>Tambah Jadwal - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-calendar-plus"></i> Tambah Jadwal Baru</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li><a href="../pages/jadwal.php">Jadwal</a> /</li>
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
                    <h3><i class="fas fa-calendar-alt"></i> Form Jadwal Kegiatan</h3>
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
                                    value="<?php echo date('Y-m-d'); ?>"
                                    min="2025-12-23"
                                    max="2026-02-04"
                                    required>
                                <small style="color: #858796;">
                                    Periode KKN: 23 Des 2025 - 4 Feb 2026
                                </small>
                            </div>

                            <div class="form-col">
                                <label for="waktu"><i class="fas fa-clock"></i> Waktu Kegiatan</label>
                                <input type="time"
                                    id="waktu"
                                    name="waktu"
                                    class="form-control"
                                    value="08:00"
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
                                    placeholder="Contoh: Rapat Koordinasi Mingguan"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="penanggung_jawab"><i class="fas fa-user-check"></i> Penanggung Jawab</label>
                                <input type="text"
                                    id="penanggung_jawab"
                                    name="penanggung_jawab"
                                    class="form-control"
                                    placeholder="Nama penanggung jawab"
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
                                    placeholder="Contoh: Balai Desa Plandi"
                                    required>
                            </div>

                            <div class="form-col">
                                <label for="keterangan"><i class="fas fa-sticky-note"></i> Keterangan (Opsional)</label>
                                <input type="text"
                                    id="keterangan"
                                    name="keterangan"
                                    class="form-control"
                                    placeholder="Contoh: Bawa laptop dan proposal">
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-calendar-plus"></i> Tambah Jadwal
                            </button>
                            <a href="../pages/jadwal.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview Jadwal -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="far fa-eye"></i> Preview Jadwal</h3>
                </div>
                <div class="card-body">
                    <div id="previewJadwal" style="padding: 20px; background: #f8f9fc; border-radius: 5px; text-align: center;">
                        <p style="color: #858796;">
                            <i class="fas fa-info-circle"></i>
                            Form akan ditampilkan di sini setelah diisi
                        </p>
                    </div>
                </div>
            </div>

            <script>
                // Live preview
                function updatePreview() {
                    const tanggal = document.getElementById('tanggal').value;
                    const waktu = document.getElementById('waktu').value;
                    const kegiatan = document.getElementById('kegiatan').value;
                    const penanggung_jawab = document.getElementById('penanggung_jawab').value;
                    const lokasi = document.getElementById('lokasi').value;
                    const keterangan = document.getElementById('keterangan').value;

                    if (tanggal && waktu && kegiatan) {
                        const dateObj = new Date(tanggal);
                        const hari = dateObj.toLocaleDateString('id-ID', {
                            weekday: 'long'
                        });
                        const tanggalFormatted = dateObj.toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });

                        let html = `
                            <div style="text-align: left;">
                                <h4 style="color: #4e73df; margin-bottom: 10px;">
                                    <i class="far fa-calendar"></i> ${hari}, ${tanggalFormatted}
                                </h4>
                                <div style="display: flex; align-items: center; background: white; padding: 15px; border-radius: 5px; border: 1px solid #e3e6f0;">
                                    <div style="min-width: 80px; text-align: center;">
                                        <div style="font-size: 1.2rem; font-weight: bold; color: #4e73df;">
                                            ${waktu}
                                        </div>
                                        <div style="font-size: 0.8rem; color: #858796;">WIB</div>
                                    </div>
                                    <div style="flex: 1; padding: 0 15px;">
                                        <div style="font-weight: 600; color: #5a5c69;">
                                            ${kegiatan || '[Nama Kegiatan]'}
                                        </div>
                                        <div style="margin-top: 5px; color: #858796; font-size: 0.9rem;">
                                            <i class="fas fa-map-marker-alt"></i> ${lokasi || '[Lokasi]'}
                                            | <i class="fas fa-user"></i> ${penanggung_jawab || '[Penanggung Jawab]'}
                                            ${keterangan ? `| <i class="fas fa-info-circle"></i> ${keterangan}` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        document.getElementById('previewJadwal').innerHTML = html;
                    }
                }

                // Update preview saat input berubah
                document.querySelectorAll('#tanggal, #waktu, #kegiatan, #penanggung_jawab, #lokasi, #keterangan')
                    .forEach(input => {
                        input.addEventListener('input', updatePreview);
                        input.addEventListener('change', updatePreview);
                    });

                // Inisialisasi preview
                updatePreview();
            </script>
        </main>
    </div>
</body>

</html>