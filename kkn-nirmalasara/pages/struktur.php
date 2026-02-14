<?php
// DEBUG - Tampilkan semua error
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once '../config/auth.php';
requireLogin();
require_once '../config/database.php';

// Ambil semua data struktur
$query = "SELECT * FROM struktur ORDER BY 
          CASE jabatan 
            WHEN 'Dosen Pembimbing Lapangan (DPL)' THEN 1
            WHEN 'Ketua Kelompok' THEN 2
            WHEN 'Wakil Ketua' THEN 3
            WHEN 'Sekretaris' THEN 4
            WHEN 'Bendahara' THEN 5
            ELSE 6
          END, nama";
$result = mysqli_query($conn, $query);

// Hitung per bidang
$query_bidang = "SELECT bidang, COUNT(*) as jumlah FROM struktur WHERE bidang != 'N/A' GROUP BY bidang";
$result_bidang = mysqli_query($conn, $query_bidang);
$bidang_stats = [];
while ($row = mysqli_fetch_assoc($result_bidang)) {
    $bidang_stats[$row['bidang']] = $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur - KKN Nirmalasara 70</title>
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
                <h1><i class="fas fa-users"></i> Struktur Kepanitiaan KKN</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li class="breadcrumb-item active">Struktur Kepanitiaan</li>
                </ul>
            </div>

            <!-- Stats Bidang -->
            <div class="stats-grid">
                <?php
                $bidang_colors = [
                    'Ketua' => '#4e73df',
                    'Wakil Ketua' => '#1cc88a',
                    'Sekretaris' => '#f6c23e',
                    'Bendahara' => '#e74a3b',
                    'PDD' => '#36b9cc',
                    'Humas' => '#6f42c1',
                    'Acara' => '#fd7e14',
                    'Pendidikan & Keagamaan' => '#20c997'
                ];

                foreach ($bidang_stats as $bidang => $jumlah):
                    $color = $bidang_colors[$bidang] ?? '#858796';
                ?>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: <?php echo $color; ?>;">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="stat-number"><?php echo $jumlah; ?></div>
                        <div class="stat-label"><?php echo $bidang; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Struktur Organisasi -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-sitemap"></i> Struktur Organisasi KKN Nirmalasara 70</h3>
                    <?php if (isAdmin()): ?>
                        <a href="../admin/tambah_struktur.php" class="btn btn-success" style="float: right;">
                            <i class="fas fa-plus"></i> Tambah Anggota
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <!-- Diagram Struktur -->
                    <div style="text-align: center; margin-bottom: 40px;">
                        <!-- DPL -->
                        <div style="display: inline-block; padding: 20px; background: #4e73df; color: white; border-radius: 10px; margin-bottom: 20px;">
                            <i class="fas fa-user-tie fa-2x"></i>
                            <div style="margin-top: 10px; font-weight: bold;">Dosen Pembimbing</div>
                            <div style="font-size: 0.9rem;">Nur Arifuddin, S.S., M.Pd.</div>
                        </div>

                        <div style="margin: 20px 0; position: relative;">
                            <div style="height: 30px; width: 2px; background: #4e73df; margin: 0 auto;"></div>
                            <div style="height: 20px;"></div>
                        </div>

                        <!-- Ketua & Wakil -->
                        <div style="display: flex; justify-content: center; gap: 30px; margin-bottom: 30px;">
                            <div style="padding: 20px; background: #1cc88a; color: white; border-radius: 10px; min-width: 200px;">
                                <i class="fas fa-crown fa-2x"></i>
                                <div style="margin-top: 10px; font-weight: bold;">Ketua Kelompok</div>
                                <div style="font-size: 0.9rem;">YOGA TAMA NARENDRA</div>
                            </div>

                            <div style="padding: 20px; background: #f6c23e; color: #333; border-radius: 10px; min-width: 200px;">
                                <i class="fas fa-user-shield fa-2x"></i>
                                <div style="margin-top: 10px; font-weight: bold;">Wakil Ketua</div>
                                <div style="font-size: 0.9rem;">AMELIA YULI ARIANTI</div>
                            </div>
                        </div>

                        <!-- Sekretaris & Bendahara -->
                        <div style="display: flex; justify-content: center; gap: 30px; margin-top: 20px;">
                            <div style="padding: 15px; background: #e74a3b; color: white; border-radius: 10px; min-width: 180px;">
                                <i class="fas fa-file-alt fa-lg"></i>
                                <div style="margin-top: 10px; font-weight: bold;">Sekretaris</div>
                                <div style="font-size: 0.9rem;">R.A MEIDI CHUSNUL CHOTIMAH</div>
                            </div>

                            <div style="padding: 15px; background: #36b9cc; color: white; border-radius: 10px; min-width: 180px;">
                                <i class="fas fa-money-bill-wave fa-lg"></i>
                                <div style="margin-top: 10px; font-weight: bold;">Bendahara</div>
                                <div style="font-size: 0.9rem;">RIMA OKTAFIANA ZALIANTI</div>
                            </div>
                        </div>

                        <!-- Divisi -->
                        <div style="margin-top: 40px;">
                            <h4 style="color: #5a5c69; margin-bottom: 20px;">Divisi Pelaksana</h4>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                                <div style="padding: 15px; background: #6f42c1; color: white; border-radius: 10px;">
                                    <i class="fas fa-users"></i>
                                    <div style="margin-top: 10px; font-weight: bold;">PDD</div>
                                    <div style="font-size: 0.9rem;">3 Anggota</div>
                                </div>

                                <div style="padding: 15px; background: #fd7e14; color: white; border-radius: 10px;">
                                    <i class="fas fa-bullhorn"></i>
                                    <div style="margin-top: 10px; font-weight: bold;">Humas</div>
                                    <div style="font-size: 0.9rem;">3 Anggota</div>
                                </div>

                                <div style="padding: 15px; background: #20c997; color: white; border-radius: 10px;">
                                    <i class="fas fa-calendar-alt"></i>
                                    <div style="margin-top: 10px; font-weight: bold;">Acara</div>
                                    <div style="font-size: 0.9rem;">3 Anggota</div>
                                </div>

                                <div style="padding: 15px; background: #6610f2; color: white; border-radius: 10px;">
                                    <i class="fas fa-graduation-cap"></i>
                                    <div style="margin-top: 10px; font-weight: bold;">Pendidikan & Keagamaan</div>
                                    <div style="font-size: 0.9rem;">2 Anggota</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Anggota -->
                    <h4 style="color: #5a5c69; margin-top: 40px; margin-bottom: 20px;">
                        <i class="fas fa-list"></i> Daftar Lengkap Anggota
                    </h4>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jabatan</th>
                                    <th>Nama Lengkap</th>
                                    <th>NIM</th>
                                    <th>Bidang</th>
                                    <th>Jurusan</th>
                                    <th>Kontak</th>
                                    <?php if (isAdmin()): ?>
                                        <th>Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($anggota = mysqli_fetch_assoc($result)):
                                    $jabatan_color = '';
                                    switch ($anggota['jabatan']) {
                                        case 'Dosen Pembimbing Lapangan (DPL)':
                                            $jabatan_color = 'badge-primary';
                                            break;
                                        case 'Ketua Kelompok':
                                            $jabatan_color = 'badge-success';
                                            break;
                                        case 'Wakil Ketua':
                                        case 'Sekretaris':
                                        case 'Bendahara':
                                            $jabatan_color = 'badge-warning';
                                            break;
                                        default:
                                            $jabatan_color = 'badge-info';
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <span class="badge <?php echo $jabatan_color; ?>">
                                                <?php echo $anggota['jabatan']; ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600;">
                                            <?php echo htmlspecialchars($anggota['nama']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($anggota['nim']); ?></td>
                                        <td>
                                            <span class="badge" style="background: <?php echo $bidang_colors[$anggota['bidang']] ?? '#858796'; ?>; color: white;">
                                                <?php echo $anggota['bidang']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($anggota['jurusan']); ?></td>
                                        <td>
                                            <?php if ($anggota['kontak'] && $anggota['kontak'] != '0812xxxxxx'): ?>
                                                <a href="https://wa.me/62<?php echo substr($anggota['kontak'], 1); ?>"
                                                    target="_blank"
                                                    style="color: #4e73df; text-decoration: none;">
                                                    <i class="fab fa-whatsapp"></i>
                                                    <?php echo $anggota['kontak']; ?>
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #858796;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if (isAdmin()): ?>
                                            <td>
                                                <a href="../admin/edit_struktur.php?id=<?php echo $anggota['id']; ?>"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="../proses/proses_struktur.php?action=delete&id=<?php echo $anggota['id']; ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin hapus anggota ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Info Total -->
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fc; border-radius: 5px; text-align: center;">
                        <p style="margin: 0; color: #5a5c69;">
                            <i class="fas fa-info-circle"></i>
                            Total <strong><?php echo mysqli_num_rows($result); ?> anggota</strong> dalam struktur KKN Nirmalasara 70
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Tambahkan sebelum </body> di struktur.php -->
    <script src="../assets/js/sidebar.js"></script>
    <script>
        // Fungsi tambahan untuk struktur
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Struktur page loaded');

            // Load sidebar.js
            const script = document.createElement('script');
            script.src = '../assets/js/sidebar.js';
            script.async = true;
            document.body.appendChild(script);
        });
    </script>
</body>

</html>