<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/database.php';

// Hitung hari KKN
$start_date = new DateTime('2025-12-23');
$end_date = new DateTime('2026-02-04');
$today = new DateTime();
$total_days = $start_date->diff($end_date)->days;
$days_passed = $start_date->diff($today)->days;
$days_left = $today->diff($end_date)->days;

// Ambil 3 pengumuman terbaru
$query_pengumuman = "SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT 3";
$result_pengumuman = mysqli_query($conn, $query_pengumuman);

// Ambil jadwal hari ini
$today_str = date('Y-m-d');
$query_jadwal_hari_ini = "SELECT * FROM jadwal WHERE tanggal = '$today_str' ORDER BY waktu";
$result_jadwal_hari_ini = mysqli_query($conn, $query_jadwal_hari_ini);

// Hitung total data
$query_total_pengumuman = "SELECT COUNT(*) as total FROM pengumuman";
$result_total_pengumuman = mysqli_query($conn, $query_total_pengumuman);
$total_pengumuman = mysqli_fetch_assoc($result_total_pengumuman)['total'];

$query_total_jadwal = "SELECT COUNT(*) as total FROM jadwal";
$result_total_jadwal = mysqli_query($conn, $query_total_jadwal);
$total_jadwal = mysqli_fetch_assoc($result_total_jadwal)['total'];

$query_total_anggota = "SELECT COUNT(*) as total FROM struktur";
$result_total_anggota = mysqli_query($conn, $query_total_anggota);
$total_anggota = mysqli_fetch_assoc($result_total_anggota)['total'];

// Query untuk statistik keuangan
$query_keuangan = "SELECT
COALESCE(SUM(masuk), 0) as total_masuk,
COALESCE(SUM(keluar), 0) as total_keluar,
COALESCE(SUM(masuk - keluar), 0) as saldo
FROM keuangan";
$result_keuangan = mysqli_query($conn, $query_keuangan);
$keuangan = mysqli_fetch_assoc($result_keuangan);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KKN Nirmalasara 70</title> <!-- UBAH JUDUL -->
    <link rel="stylesheet" href="assets/css/style.css"> <!-- UBAH PATH -->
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
        <?php include 'includes/sidebar-dashboard.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard KKN</h1>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ul>
            </div>

            <!-- Countdown -->
            <div class="countdown-container">
                <div class="countdown-title">
                    <i class="fas fa-clock"></i> COUNTDOWN KKN NIRMALASARA
                </div>
                <div class="countdown-display" id="countdown-timer">
                    <!-- JavaScript akan mengisi ini -->
                </div>
                <div class="countdown-subtitle">
                    Periode: 23 Desember 2025 - 4 Februari 2026
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-number" id="hari-kkn"><?php echo $days_passed; ?></div>
                    <div class="stat-label">Hari Ke KKN</div>
                    <div class="stat-sub">dari <?php echo $total_days; ?> hari total</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_anggota; ?></div>
                    <div class="stat-label">Total Anggota</div>
                    <div class="stat-sub">15 Anggota Aktif</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_pengumuman; ?></div>
                    <div class="stat-label">Pengumuman</div>
                    <div class="stat-sub">Informasi penting</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_jadwal; ?></div>
                    <div class="stat-label">Jadwal Kegiatan</div>
                    <div class="stat-sub">Terjadwal rapi</div>
                </div>
            </div>

            <!-- QUICK INFO -->
            <div class="cards">
                <div class="card">
                    <h3>📅 Periode KKN</h3>
                    <p>23 Desember 2025 - 4 Februari 2026</p>
                    <p><strong>43 hari total</strong></p>
                </div>

                <div class="card">
                    <h3>👥 Anggota</h3>
                    <p>15 Anggota</p>
                    <p>5 Divisi</p>
                </div>

                <!-- TAMBAHKAN CARD KEUANGAN -->
                <div class="card">
                    <h3>💰 Keuangan</h3>
                    <p>Saldo: <strong>Rp <?php echo number_format($keuangan['saldo'], 0, ',', '.'); ?></strong></p>
                    <p>Masuk: Rp <?php echo number_format($keuangan['total_masuk'], 0, ',', '.'); ?></p>
                </div>

                <div class="card">
                    <h3>🔗 Link Penting</h3>
                    <p><a href="https://drive.google.com/drive/folders/1pyi-TU81HWJAY1Ls_99aMeUtiPctP_Q4" target="_blank">Google Drive</a></p>
                    <p><a href="#">Grup WhatsApp</a></p>
                </div>
            </div>

            <!-- Pengumuman Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-bullhorn"></i> Pengumuman Terbaru</h3>
                    <?php if (isAdmin()): ?>
                        <a href="admin/tambah_pengumuman.php" class="btn btn-sm btn-success" style="float: right;">
                            <i class="fas fa-plus"></i> Tambah Pengumuman
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_pengumuman) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($pengumuman = mysqli_fetch_assoc($result_pengumuman)): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($pengumuman['tanggal'])); ?></td>
                                            <td><?php echo $pengumuman['judul']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php
                                                                            echo $pengumuman['kategori'] == 'penting' ? 'danger' : ($pengumuman['kategori'] == 'rapat' ? 'warning' : 'info');
                                                                            ?>">
                                                    <?php echo ucfirst($pengumuman['kategori']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="pages/pengumuman.php#peng-<?php echo $pengumuman['id']; ?>"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <?php if (isAdmin()): ?>
                                                    <a href="admin/edit_pengumuman.php?id=<?php echo $pengumuman['id']; ?>"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Belum ada pengumuman.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Jadwal Hari Ini -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-day"></i> Jadwal Hari Ini (<?php echo date('d/m/Y'); ?>)</h3>
                    <?php if (isAdmin()): ?>
                        <a href="admin/tambah_jadwal.php" class="btn btn-sm btn-success" style="float: right;">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_jadwal_hari_ini) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Kegiatan</th>
                                        <th>Lokasi</th>
                                        <th>Penanggung Jawab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($jadwal = mysqli_fetch_assoc($result_jadwal_hari_ini)): ?>
                                        <tr>
                                            <td><?php echo date('H:i', strtotime($jadwal['waktu'])); ?></td>
                                            <td><?php echo $jadwal['kegiatan']; ?></td>
                                            <td><?php echo $jadwal['lokasi']; ?></td>
                                            <td><?php echo $jadwal['penanggung_jawab']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tidak ada jadwal untuk hari ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Link Cepat -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-link"></i> Link Cepat & Resources</h3>
                </div>
                <div class="card-body">
                    <div class="stats-grid">
                        <a href="https://drive.google.com/drive/folders/1pyi-TU81HWJAY1Ls_99aMeUtiPctP_Q4" target="_blank" class="stat-card" style="text-decoration: none;">
                            <div class="stat-icon blue">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <div class="stat-number">Google Drive</div>
                            <div class="stat-label">Dokumen KKN</div>
                        </a>

                        <a href="#" class="stat-card" style="text-decoration: none;">
                            <div class="stat-icon green">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="stat-number">WhatsApp</div>
                            <div class="stat-label">Grup Komunikasi</div>
                        </a>

                        <a href="pages/struktur.php" class="stat-card" style="text-decoration: none;">
                            <div class="stat-icon yellow">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="stat-number">Kontak</div>
                            <div class="stat-label">Anggota & DPL</div>
                        </a>

                        <!-- TAMBAHKAN LINK KEUANGAN -->
                        <a href="pages/keuangan.php" class="stat-card" style="text-decoration: none;">
                            <div class="stat-icon purple">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-number">Keuangan</div>
                            <div class="stat-label">Laporan & Transaksi</div>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- SETELAH SCRIPT COUNTDOWN, TAMBAHKAN INI -->
    <script>
        // Simple Hamburger Toggle for Dashboard
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard with hamburger script loaded');

            const hamburger = document.querySelector('.hamburger-menu');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');

            console.log('Elements:', {
                hamburger: !!hamburger,
                sidebar: !!sidebar,
                overlay: !!overlay
            });

            if (hamburger && sidebar) {
                // Toggle sidebar on hamburger click
                hamburger.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Hamburger clicked!');

                    sidebar.classList.toggle('active');
                    if (overlay) overlay.classList.toggle('active');

                    console.log('Sidebar has active class:', sidebar.classList.contains('active'));
                });

                // Close sidebar on overlay click
                if (overlay) {
                    overlay.addEventListener('click', function() {
                        console.log('Overlay clicked');
                        sidebar.classList.remove('active');
                        this.classList.remove('active');
                    });
                }

                // Make sure hamburger is visible on mobile
                if (window.innerWidth <= 768) {
                    hamburger.style.display = 'flex';
                }

                // Debug: Force show sidebar for testing
                console.log('Window width:', window.innerWidth);
                console.log('Sidebar left:', getComputedStyle(sidebar).left);
            } else {
                console.error('Missing elements for sidebar toggle');
            }

            // Countdown timer
            function updateCountdown() {
                const endDate = new Date('2026-02-04T23:59:59').getTime();
                const now = new Date().getTime();
                const distance = endDate - now;

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                const countdownEl = document.getElementById('countdown-timer');
                if (countdownEl) {
                    countdownEl.innerHTML = `${days} Hari ${hours} Jam ${minutes} Menit ${seconds} Detik`;
                }

                const startDate = new Date('2025-12-23').getTime();
                const daysPassed = Math.floor((now - startDate) / (1000 * 60 * 60 * 24));
                const hariKknEl = document.getElementById('hari-kkn');
                if (hariKknEl && daysPassed >= 0) {
                    hariKknEl.innerHTML = daysPassed;
                }

                if (distance < 0 && countdownEl) {
                    countdownEl.innerHTML = "KKN SELESAI!";
                }
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        });
    </script>
</body>

</html>