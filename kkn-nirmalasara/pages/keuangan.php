<?php
require_once '../config/auth.php';
requireLogin();
require_once '../config/database.php';

// Inisialisasi variabel
$saldo = 0;
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
$divisi_filter = isset($_GET['divisi']) ? $_GET['divisi'] : '';

// Hitung saldo saat ini
$query_saldo = "SELECT 
                COALESCE(SUM(masuk), 0) as total_masuk,
                COALESCE(SUM(keluar), 0) as total_keluar
                FROM keuangan";
$result_saldo = mysqli_query($conn, $query_saldo);
if ($result_saldo) {
    $saldo_data = mysqli_fetch_assoc($result_saldo);
    $saldo = $saldo_data['total_masuk'] - $saldo_data['total_keluar'];
}

// Query data keuangan dengan filter
$query_filter = " WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
if ($divisi_filter) {
    $query_filter .= " AND divisi = '$divisi_filter'";
}

$query_keuangan = "SELECT * FROM keuangan $query_filter ORDER BY tanggal DESC, waktu DESC";
$result_keuangan = mysqli_query($conn, $query_keuangan);

// Ambil daftar divisi unik
$query_divisi = "SELECT DISTINCT divisi FROM keuangan ORDER BY divisi";
$result_divisi = mysqli_query($conn, $query_divisi);

// Proses tambah transaksi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_transaksi'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $divisi = mysqli_real_escape_string($conn, $_POST['divisi']);
    $masuk = floatval($_POST['masuk']);
    $keluar = floatval($_POST['keluar']);
    $bukti = mysqli_real_escape_string($conn, $_POST['bukti']);

    // Hitung saldo baru
    $saldo_transaksi = $saldo + $masuk - $keluar;

    $query = "INSERT INTO keuangan (tanggal, waktu, keterangan, divisi, masuk, keluar, saldo, bukti, created_by) 
              VALUES ('$tanggal', '$waktu', '$keterangan', '$divisi', $masuk, $keluar, $saldo_transaksi, '$bukti', '{$_SESSION['username']}')";

    if (mysqli_query($conn, $query)) {
        header('Location: keuangan.php?success=ditambahkan&bulan=' . $bulan);
        exit();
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
    <title>Keuangan - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <h1><i class="fas fa-money-bill-wave"></i> Manajemen Keuangan KKN</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li class="breadcrumb-item active">Keuangan</li>
                </ul>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Transaksi berhasil <?php echo $_GET['success']; ?>!
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Saldo & Statistik -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-number">Rp <?php echo number_format($saldo, 0, ',', '.'); ?></div>
                    <div class="stat-label">Saldo Saat Ini</div>
                </div>

                <?php
                // Statistik bulan ini
                $query_stats = "SELECT 
                                COALESCE(SUM(masuk), 0) as masuk_bulan,
                                COALESCE(SUM(keluar), 0) as keluar_bulan
                                FROM keuangan 
                                WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
                $result_stats = mysqli_query($conn, $query_stats);
                $stats = mysqli_fetch_assoc($result_stats);
                ?>

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stat-number">Rp <?php echo number_format($stats['masuk_bulan'], 0, ',', '.'); ?></div>
                    <div class="stat-label">Pemasukan Bulan Ini</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="stat-number">Rp <?php echo number_format($stats['keluar_bulan'], 0, ',', '.'); ?></div>
                    <div class="stat-label">Pengeluaran Bulan Ini</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="stat-number"><?php
                                                $netto = $stats['masuk_bulan'] - $stats['keluar_bulan'];
                                                echo 'Rp ' . number_format($netto, 0, ',', '.');
                                                ?></div>
                    <div class="stat-label">Netto Bulan Ini</div>
                </div>
            </div>

            <!-- Filter & Tools -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-filter"></i> Filter & Export</h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="form-row">
                        <div class="form-col">
                            <label>Bulan:</label>
                            <input type="month"
                                name="bulan"
                                class="form-control"
                                value="<?php echo $bulan; ?>"
                                onchange="this.form.submit()">
                        </div>

                        <div class="form-col">
                            <label>Divisi:</label>
                            <select name="divisi" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua Divisi</option>
                                <?php while ($divisi = mysqli_fetch_assoc($result_divisi)): ?>
                                    <option value="<?php echo $divisi['divisi']; ?>"
                                        <?php echo $divisi['divisi'] == $divisi_filter ? 'selected' : ''; ?>>
                                        <?php echo $divisi['divisi']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-col" style="align-self: flex-end;">
                            <div style="display: flex; gap: 10px;">
                                <button type="button" onclick="exportToExcel()" class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </button>
                                <button type="button" onclick="printLaporan()" class="btn btn-primary">
                                    <i class="fas fa-print"></i> Cetak Laporan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Tambah Transaksi (Admin only) -->
            <?php if (isAdmin()): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-plus-circle"></i> Tambah Transaksi Baru</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="formTransaksi">
                            <div class="form-row">
                                <div class="form-col">
                                    <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal</label>
                                    <input type="date"
                                        id="tanggal"
                                        name="tanggal"
                                        class="form-control"
                                        value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>

                                <div class="form-col">
                                    <label for="waktu"><i class="fas fa-clock"></i> Waktu</label>
                                    <input type="time"
                                        id="waktu"
                                        name="waktu"
                                        class="form-control"
                                        value="<?php echo date('H:i'); ?>"
                                        required>
                                </div>

                                <div class="form-col">
                                    <label for="divisi"><i class="fas fa-users"></i> Divisi</label>
                                    <select id="divisi" name="divisi" class="form-control" required>
                                        <option value="">Pilih Divisi</option>
                                        <option value="Koordinator">Koordinator</option>
                                        <option value="PDD">PDD</option>
                                        <option value="Humas">Humas</option>
                                        <option value="Acara">Acara</option>
                                        <option value="Pendidikan">Pendidikan & Keagamaan</option>
                                        <option value="Umum">Umum</option>
                                        <option value="Kas">Kas</option>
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
                                        placeholder="Contoh: Iuran anggota, Beli ATK, Transportasi"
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
                                        value="0"
                                        onchange="updateKeluar()">
                                </div>

                                <div class="form-col">
                                    <label for="keluar"><i class="fas fa-sign-out-alt"></i> Pengeluaran (Rp)</label>
                                    <input type="number"
                                        id="keluar"
                                        name="keluar"
                                        class="form-control"
                                        min="0"
                                        step="100"
                                        value="0"
                                        onchange="updateMasuk()">
                                </div>

                                <div class="form-col">
                                    <label for="bukti"><i class="fas fa-receipt"></i> Bukti/No. Kwitansi</label>
                                    <input type="text"
                                        id="bukti"
                                        name="bukti"
                                        class="form-control"
                                        placeholder="Contoh: KW-001, Transfer, Nota">
                                </div>
                            </div>

                            <div id="saldoInfo" style="margin-top: 20px; padding: 15px; background: #f8f9fc; border-radius: 5px; text-align: center;">
                                <h4 style="color: #5a5c69; margin-bottom: 10px;">
                                    Saldo Saat Ini: <span id="saldoNow">Rp <?php echo number_format($saldo, 0, ',', '.'); ?></span>
                                </h4>
                                <p style="margin: 0; color: #858796;">
                                    Saldo setelah transaksi: <span id="saldoAfter">Rp <?php echo number_format($saldo, 0, ',', '.'); ?></span>
                                </p>
                            </div>

                            <div style="margin-top: 30px; text-align: center;">
                                <button type="submit" name="tambah_transaksi" class="btn btn-success" style="padding: 12px 30px;">
                                    <i class="fas fa-save"></i> Simpan Transaksi
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Daftar Transaksi -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Daftar Transaksi</h3>
                    <span class="badge badge-info">
                        <?php echo mysqli_num_rows($result_keuangan); ?> transaksi
                    </span>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_keuangan) > 0): ?>
                        <div class="table-responsive" id="tableKeuangan">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Keterangan</th>
                                        <th>Divisi</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>Saldo</th>
                                        <th>Bukti</th>
                                        <?php if (isAdmin()): ?>
                                            <th>Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $running_saldo = 0;
                                    // Hitung saldo awal bulan
                                    $query_saldo_awal = "SELECT COALESCE(SUM(masuk - keluar), 0) as saldo_awal 
                                                        FROM keuangan 
                                                        WHERE tanggal < '$bulan-01'";
                                    $result_saldo_awal = mysqli_query($conn, $query_saldo_awal);
                                    $saldo_awal = mysqli_fetch_assoc($result_saldo_awal)['saldo_awal'];
                                    $running_saldo = $saldo_awal;
                                    ?>

                                    <!-- Saldo Awal -->
                                    <tr style="background: #f8f9fc; font-weight: bold;">
                                        <td colspan="7" style="text-align: right;">Saldo Awal Bulan:</td>
                                        <td colspan="<?php echo isAdmin() ? '3' : '2'; ?>">
                                            Rp <?php echo number_format($saldo_awal, 0, ',', '.'); ?>
                                        </td>
                                    </tr>

                                    <?php while ($transaksi = mysqli_fetch_assoc($result_keuangan)):
                                        $running_saldo += $transaksi['masuk'] - $transaksi['keluar'];
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($transaksi['tanggal'])); ?></td>
                                            <td><?php echo date('H:i', strtotime($transaksi['waktu'])); ?></td>
                                            <td><?php echo htmlspecialchars($transaksi['keterangan']); ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo $transaksi['divisi']; ?>
                                                </span>
                                            </td>
                                            <td style="color: #1cc88a; font-weight: bold;">
                                                <?php if ($transaksi['masuk'] > 0): ?>
                                                    Rp <?php echo number_format($transaksi['masuk'], 0, ',', '.'); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td style="color: #e74a3b; font-weight: bold;">
                                                <?php if ($transaksi['keluar'] > 0): ?>
                                                    Rp <?php echo number_format($transaksi['keluar'], 0, ',', '.'); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td style="font-weight: bold;">
                                                Rp <?php echo number_format($running_saldo, 0, ',', '.'); ?>
                                            </td>
                                            <td>
                                                <?php if ($transaksi['bukti']): ?>
                                                    <span class="badge badge-secondary">
                                                        <?php echo $transaksi['bukti']; ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <?php if (isAdmin()): ?>
                                                <td>
                                                    <a href="../admin/edit_keuangan.php?id=<?php echo $transaksi['id']; ?>"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="../proses/proses_keuangan.php?action=delete&id=<?php echo $transaksi['id']; ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin hapus transaksi ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endwhile; ?>

                                    <!-- Total -->
                                    <tr style="background: #f8f9fc; font-weight: bold;">
                                        <td colspan="5">Total:</td>
                                        <td style="color: #1cc88a;">
                                            Rp <?php echo number_format($stats['masuk_bulan'], 0, ',', '.'); ?>
                                        </td>
                                        <td style="color: #e74a3b;">
                                            Rp <?php echo number_format($stats['keluar_bulan'], 0, ',', '.'); ?>
                                        </td>
                                        <td colspan="<?php echo isAdmin() ? '3' : '2'; ?>">
                                            Rp <?php echo number_format($running_saldo, 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Grafik Keuangan -->
                        <div style="margin-top: 40px;">
                            <h4 style="color: #5a5c69; margin-bottom: 20px;">
                                <i class="fas fa-chart-bar"></i> Grafik Keuangan Bulan Ini
                            </h4>
                            <div style="max-width: 800px; margin: 0 auto;">
                                <canvas id="keuanganChart"></canvas>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Tidak ada transaksi untuk <?php echo date('F Y', strtotime($bulan . '-01')); ?>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Fungsi untuk update form
        function updateKeluar() {
            if (document.getElementById('masuk').value > 0) {
                document.getElementById('keluar').value = 0;
            }
            updateSaldoAfter();
        }

        function updateMasuk() {
            if (document.getElementById('keluar').value > 0) {
                document.getElementById('masuk').value = 0;
            }
            updateSaldoAfter();
        }

        function updateSaldoAfter() {
            const saldoNow = <?php echo $saldo; ?>;
            const masuk = parseFloat(document.getElementById('masuk').value) || 0;
            const keluar = parseFloat(document.getElementById('keluar').value) || 0;
            const saldoAfter = saldoNow + masuk - keluar;

            document.getElementById('saldoAfter').textContent =
                'Rp ' + saldoAfter.toLocaleString('id-ID');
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
                    row.push(cols[j].innerText);
                }

                csv.push(row.join(','));
            }

            // Download CSV
            const csvString = csv.join('\n');
            const blob = new Blob([csvString], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
            link.setAttribute("href", url);
            link.setAttribute("download", `laporan_keuangan_<?php echo $bulan; ?>.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Print Laporan
        function printLaporan() {
            const printContent = document.getElementById('tableKeuangan').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Laporan Keuangan KKN Nirmalasara 70</title>
                    <style>
                        body { font-family: Arial; margin: 20px; }
                        h1 { text-align: center; color: #4e73df; }
                        h2 { text-align: center; color: #5a5c69; }
                        .header-info { text-align: center; margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th { background: #f8f9fc; padding: 10px; text-align: left; border: 1px solid #ddd; }
                        td { padding: 8px; border: 1px solid #ddd; }
                        .text-right { text-align: right; }
                        .text-green { color: #1cc88a; }
                        .text-red { color: #e74a3b; }
                        @media print {
                            .no-print { display: none; }
                            body { margin: 10px; }
                        }
                    </style>
                </head>
                <body>
                    <h1>LAPORAN KEUANGAN KKN NIRMALASARA 70</h1>
                    <div class="header-info">
                        <h2>Periode: <?php echo date('F Y', strtotime($bulan . '-01')); ?></h2>
                        <p>Desa Plandi, Wonosari, Malang</p>
                        <p>Saldo Awal: Rp <?php echo number_format($saldo_awal, 0, ',', '.'); ?></p>
                        <p>Saldo Akhir: Rp <?php echo number_format($running_saldo, 0, ',', '.'); ?></p>
                        <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
                    </div>
                    ${printContent}
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #4e73df; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            🖨️ Cetak Laporan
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

        // Grafik Keuangan
        <?php
        // Data untuk grafik harian
        $query_harian = "SELECT 
                        tanggal,
                        SUM(masuk) as total_masuk,
                        SUM(keluar) as total_keluar
                        FROM keuangan 
                        WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'
                        GROUP BY tanggal 
                        ORDER BY tanggal";
        $result_harian = mysqli_query($conn, $query_harian);

        $labels = [];
        $data_masuk = [];
        $data_keluar = [];

        while ($row = mysqli_fetch_assoc($result_harian)) {
            $labels[] = date('d M', strtotime($row['tanggal']));
            $data_masuk[] = $row['total_masuk'];
            $data_keluar[] = $row['total_keluar'];
        }
        ?>

        <?php if (count($labels) > 0): ?>
            const ctx = document.getElementById('keuanganChart').getContext('2d');
            const keuanganChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labels); ?>,
                    datasets: [{
                            label: 'Pemasukan',
                            data: <?php echo json_encode($data_masuk); ?>,
                            backgroundColor: '#1cc88a',
                            borderColor: '#1cc88a',
                            borderWidth: 1
                        },
                        {
                            label: 'Pengeluaran',
                            data: <?php echo json_encode($data_keluar); ?>,
                            backgroundColor: '#e74a3b',
                            borderColor: '#e74a3b',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
    <!-- Tambahkan sebelum </body> di keuangan.php -->
    <script src="../assets/js/sidebar.js"></script>
    <script>
        // Fungsi untuk keuangan (jika ada)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Keuangan page loaded');

            // Load sidebar.js
            const script = document.createElement('script');
            script.src = '../assets/js/sidebar.js';
            script.async = true;
            document.body.appendChild(script);
        });
    </script>
</body>

</html>