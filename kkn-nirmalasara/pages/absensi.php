<?php
require_once '../config/auth.php';
requireLogin();
require_once '../config/database.php';

$today = date('Y-m-d');
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Ambil data absensi bulan ini
$query_absensi = "SELECT * FROM absensi 
                  WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan' 
                  ORDER BY tanggal DESC, waktu_absen DESC";
$result_absensi = mysqli_query($conn, $query_absensi);

// Statistik bulan ini
$query_stats = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha
                FROM absensi 
                WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
$result_stats = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($result_stats);

// Proses absensi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['absen'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Cek apakah sudah absen hari ini
    $check_query = "SELECT * FROM absensi WHERE nama = '$nama' AND tanggal = '$tanggal'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Update absensi
        $update_query = "UPDATE absensi SET 
                        status = '$status', 
                        keterangan = '$keterangan',
                        waktu_absen = NOW()
                        WHERE nama = '$nama' AND tanggal = '$tanggal'";
        mysqli_query($conn, $update_query);
        $message = "Absensi berhasil diperbarui!";
    } else {
        // Insert baru
        $insert_query = "INSERT INTO absensi (nama, tanggal, status, keterangan) 
                         VALUES ('$nama', '$tanggal', '$status', '$keterangan')";
        mysqli_query($conn, $insert_query);
        $message = "Absensi berhasil dicatat!";
    }

    echo "<script>
        alert('$message');
        window.location.href = 'absensi.php?bulan=$bulan&success=1';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>
    <!-- HAMBURGER MENU -->
    <button class="hamburger-menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay"></div>
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar-pages.php'; ?>

        <main class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1><i class="fas fa-clipboard-check"></i> Absensi KKN</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li class="breadcrumb-item active">Absensi</li>
                </ul>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Absensi berhasil dicatat!
                </div>
            <?php endif; ?>

            <!-- Statistik -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total'] ?: '0'; ?></div>
                    <div class="stat-label">Total Absensi</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['hadir'] ?: '0'; ?></div>
                    <div class="stat-label">Hadir</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['izin'] ?: '0'; ?></div>
                    <div class="stat-label">Izin</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo ($stats['sakit'] ?: '0') + ($stats['alpha'] ?: '0'); ?></div>
                    <div class="stat-label">Tidak Hadir</div>
                </div>
            </div>

            <!-- Form Absensi -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Form Absensi Harian</h3>
                </div>
                <div class="card-body">
                    <form method="POST" id="formAbsensi">
                        <div class="form-row">
                            <div class="form-col">
                                <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                                <input type="text"
                                    id="nama"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                    list="anggota-list">
                                <datalist id="anggota-list">
                                    <?php
                                    $query_anggota = "SELECT nama FROM struktur";
                                    $result_anggota = mysqli_query($conn, $query_anggota);
                                    while ($anggota = mysqli_fetch_assoc($result_anggota)) {
                                        echo '<option value="' . htmlspecialchars($anggota['nama']) . '">';
                                    }
                                    ?>
                                </datalist>
                            </div>

                            <div class="form-col">
                                <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal</label>
                                <input type="date"
                                    id="tanggal"
                                    name="tanggal"
                                    class="form-control"
                                    value="<?php echo $today; ?>"
                                    max="<?php echo $today; ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 20px;">
                            <div class="form-col">
                                <label for="status"><i class="fas fa-clipboard-check"></i> Status Kehadiran</label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="hadir">✅ Hadir</option>
                                    <option value="izin">📝 Izin</option>
                                    <option value="sakit">🏥 Sakit</option>
                                    <option value="alpha">❌ Alpha/Tidak Hadir</option>
                                </select>
                            </div>

                            <div class="form-col">
                                <label for="keterangan"><i class="fas fa-sticky-note"></i> Keterangan (Opsional)</label>
                                <input type="text"
                                    id="keterangan"
                                    name="keterangan"
                                    class="form-control"
                                    placeholder="Contoh: Ijin ke rumah sakit">
                            </div>
                        </div>

                        <div style="margin-top: 30px; text-align: center;">
                            <button type="submit" name="absen" class="btn btn-success" style="padding: 15px 30px; font-size: 1.1rem;">
                                <i class="fas fa-paper-plane"></i> Kirim Absensi
                            </button>
                            <button type="button" onclick="resetForm()" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset Form
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Filter & Export -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-filter"></i> Filter & Export Data</h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="form-row">
                        <div class="form-col">
                            <label for="filterBulan">Tampilkan Bulan:</label>
                            <input type="month"
                                id="filterBulan"
                                name="bulan"
                                class="form-control"
                                value="<?php echo $bulan; ?>"
                                onchange="this.form.submit()">
                        </div>

                        <div class="form-col">
                            <label>Aksi:</label>
                            <div style="display: flex; gap: 10px;">
                                <button type="button" onclick="printTable()" class="btn btn-primary">
                                    <i class="fas fa-print"></i> Cetak
                                </button>
                                <button type="button" onclick="exportToExcel()" class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Absensi -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Rekap Absensi <?php echo date('F Y', strtotime($bulan . '-01')); ?></h3>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_absensi) > 0): ?>
                        <div class="table-responsive" id="tableAbsensi">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>Waktu Absen</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($absensi = mysqli_fetch_assoc($result_absensi)):
                                        $status_badge = [
                                            'hadir' => 'badge-success',
                                            'izin' => 'badge-warning',
                                            'sakit' => 'badge-info',
                                            'alpha' => 'badge-danger'
                                        ][$absensi['status']] ?? 'badge-secondary';

                                        $status_text = [
                                            'hadir' => 'Hadir',
                                            'izin' => 'Izin',
                                            'sakit' => 'Sakit',
                                            'alpha' => 'Alpha'
                                        ][$absensi['status']] ?? $absensi['status'];
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($absensi['tanggal'])); ?></td>
                                            <td style="font-weight: 600;"><?php echo htmlspecialchars($absensi['nama']); ?></td>
                                            <td>
                                                <span class="badge <?php echo $status_badge; ?>">
                                                    <?php echo $status_text; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($absensi['keterangan']); ?></td>
                                            <td><?php echo date('H:i', strtotime($absensi['waktu_absen'])); ?></td>
                                            <td>
                                                <?php if (isAdmin()): ?>
                                                    <a href="../proses/proses_absensi.php?action=delete&id=<?php echo $absensi['id']; ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin hapus absensi ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Grafik Kehadiran -->
                        <div style="margin-top: 40px;">
                            <h4 style="color: #5a5c69; margin-bottom: 20px;">
                                <i class="fas fa-chart-pie"></i> Grafik Kehadiran Bulan Ini
                            </h4>
                            <div style="max-width: 400px; margin: 0 auto;">
                                <canvas id="kehadiranChart"></canvas>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Tidak ada data absensi untuk <?php echo date('F Y', strtotime($bulan . '-01')); ?>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Reset form
        function resetForm() {
            document.getElementById('formAbsensi').reset();
            document.getElementById('tanggal').value = '<?php echo $today; ?>';
        }

        // Cetak tabel
        function printTable() {
            const printContent = document.getElementById('tableAbsensi').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Cetak Absensi KKN Nirmalasara</title>
                    <style>
                        body { font-family: Arial; margin: 20px; }
                        h1 { text-align: center; color: #4e73df; }
                        .print-info { margin-bottom: 20px; text-align: center; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th { background: #f8f9fc; padding: 10px; text-align: left; border: 1px solid #ddd; }
                        td { padding: 10px; border: 1px solid #ddd; }
                        .badge { padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; }
                        .badge-success { background: #d1f7e3; color: #1cc88a; }
                        .badge-warning { background: #fff8e1; color: #f6c23e; }
                        .badge-info { background: #e6f3ff; color: #4e73df; }
                        .badge-danger { background: #ffe6e6; color: #e74a3b; }
                        @media print {
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <h1>ABSENSI KKN NIRMALASARA 70</h1>
                    <div class="print-info">
                        <p>Periode: <?php echo date('F Y', strtotime($bulan . '-01')); ?></p>
                        <p>Desa Plandi, Wonosari, Malang</p>
                        <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
                    </div>
                    ${printContent}
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #4e73df; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            🖨️ Cetak Dokumen
                        </button>
                        <button onclick="window.close()" style="padding: 10px 20px; background: #e74a3b; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                            ❌ Tutup
                        </button>
                    </div>
                </body>
                </html>
            `;

            window.print();
            document.body.innerHTML = originalContent;
            location.reload();
        }

        // Export to Excel (sederhana)
        function exportToExcel() {
            const table = document.querySelector('.table');
            const rows = table.querySelectorAll('tr');
            let csv = [];

            for (let i = 0; i < rows.length; i++) {
                const row = [],
                    cols = rows[i].querySelectorAll('td, th');

                for (let j = 0; j < cols.length; j++) {
                    // Hapus badge dan icon
                    let text = cols[j].innerText;
                    row.push(text.replace(/[✅📝🏥❌]/g, '').trim());
                }

                csv.push(row.join(','));
            }

            // Download CSV
            const csvString = csv.join('\n');
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', `absensi_kkn_<?php echo $bulan; ?>.csv`);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        // Grafik Kehadiran
        <?php if ($stats['total'] > 0): ?>
            const ctx = document.getElementById('kehadiranChart').getContext('2d');
            const kehadiranChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                    datasets: [{
                        data: [
                            <?php echo $stats['hadir'] ?: 0; ?>,
                            <?php echo $stats['izin'] ?: 0; ?>,
                            <?php echo $stats['sakit'] ?: 0; ?>,
                            <?php echo $stats['alpha'] ?: 0; ?>
                        ],
                        backgroundColor: [
                            '#1cc88a',
                            '#f6c23e',
                            '#36b9cc',
                            '#e74a3b'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Kehadiran'
                        }
                    }
                }
            });
        <?php endif; ?>

        // Auto fill tanggal hari ini
        document.addEventListener('DOMContentLoaded', function() {
            const todayInput = document.getElementById('tanggal');
            if (todayInput && !todayInput.value) {
                todayInput.value = '<?php echo $today; ?>';
            }
        });
    </script>
    <!-- Tambahkan sebelum </body> di absensi.php -->
    <script src="../assets/js/sidebar.js"></script>
    <script>
        // Reset form
        function resetForm() {
            document.getElementById('formAbsensi').reset();
            document.getElementById('tanggal').value = '<?php echo $today; ?>';
        }

        // Cetak tabel
        function printTable() {
            const printContent = document.getElementById('tableAbsensi').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Cetak Absensi KKN Nirmalasara</title>
            <style>
                body { font-family: Arial; margin: 20px; }
                h1 { text-align: center; color: #4e73df; }
                .print-info { margin-bottom: 20px; text-align: center; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th { background: #f8f9fc; padding: 10px; text-align: left; border: 1px solid #ddd; }
                td { padding: 10px; border: 1px solid #ddd; }
                .badge { padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; }
                .badge-success { background: #d1f7e3; color: #1cc88a; }
                .badge-warning { background: #fff8e1; color: #f6c23e; }
                .badge-info { background: #e6f3ff; color: #4e73df; }
                .badge-danger { background: #ffe6e6; color: #e74a3b; }
                @media print {
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <h1>ABSENSI KKN NIRMALASARA 70</h1>
            <div class="print-info">
                <p>Periode: <?php echo date('F Y', strtotime($bulan . '-01')); ?></p>
                <p>Desa Plandi, Wonosari, Malang</p>
                <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
            </div>
            ${printContent}
            <div class="no-print" style="margin-top: 30px; text-align: center;">
                <button onclick="window.print()" style="padding: 10px 20px; background: #4e73df; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    🖨️ Cetak Dokumen
                </button>
                <button onclick="window.close()" style="padding: 10px 20px; background: #e74a3b; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                    ❌ Tutup
                </button>
            </div>
        </body>
        </html>
    `;

            window.print();
            document.body.innerHTML = originalContent;
            location.reload();
        }

        // Export to Excel
        function exportToExcel() {
            const table = document.querySelector('.table');
            const rows = table.querySelectorAll('tr');
            let csv = [];

            for (let i = 0; i < rows.length; i++) {
                const row = [],
                    cols = rows[i].querySelectorAll('td, th');

                for (let j = 0; j < cols.length; j++) {
                    let text = cols[j].innerText;
                    row.push(text.replace(/[✅📝🏥❌]/g, '').trim());
                }

                csv.push(row.join(','));
            }

            const csvString = csv.join('\n');
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', `absensi_kkn_<?php echo $bulan; ?>.csv`);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        // Auto fill tanggal hari ini
        document.addEventListener('DOMContentLoaded', function() {
            const todayInput = document.getElementById('tanggal');
            if (todayInput && !todayInput.value) {
                todayInput.value = '<?php echo $today; ?>';
            }

            // Load sidebar.js
            const script = document.createElement('script');
            script.src = '../assets/js/sidebar.js';
            script.async = true;
            document.body.appendChild(script);
        });
    </script>
</body>

</html>