<?php
require_once '../config/auth.php';
requireLogin();
require_once '../config/database.php';

// Filter bulan dan tahun
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Ambil jadwal berdasarkan filter
$query = "SELECT * FROM jadwal 
          WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun 
          ORDER BY tanggal, waktu";
$result = mysqli_query($conn, $query);

// Ambil jadwal untuk dropdown
$query_bulan = "SELECT DISTINCT 
                MONTH(tanggal) as bulan, 
                YEAR(tanggal) as tahun 
                FROM jadwal 
                ORDER BY tahun DESC, bulan DESC";
$result_bulan = mysqli_query($conn, $query_bulan);

// Nama bulan
$nama_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal - KKN Nirmalasara 70</title>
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
                <h1><i class="fas fa-calendar-alt"></i> Jadwal Kegiatan KKN</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li class="breadcrumb-item active">Jadwal Kegiatan</li>
                </ul>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Jadwal berhasil <?php echo $_GET['success']; ?>!
                </div>
            <?php endif; ?>

            <!-- Filter & Tools -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="form-row">
                        <div class="form-col">
                            <label>Pilih Bulan:</label>
                            <select name="bulan" class="form-control" onchange="this.form.submit()">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == $bulan ? 'selected' : ''; ?>>
                                        <?php echo $nama_bulan[$i]; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-col">
                            <label>Pilih Tahun:</label>
                            <select name="tahun" class="form-control" onchange="this.form.submit()">
                                <?php for ($y = 2025; $y <= 2026; $y++): ?>
                                    <option value="<?php echo $y; ?>" <?php echo $y == $tahun ? 'selected' : ''; ?>>
                                        <?php echo $y; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <?php if (isAdmin()): ?>
                            <div class="form-col" style="align-self: flex-end;">
                                <a href="../admin/tambah_jadwal.php" class="btn btn-success">
                                    <i class="fas fa-plus"></i> Tambah Jadwal
                                </a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Jadwal Per Bulan -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <i class="fas fa-calendar"></i>
                        Jadwal <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?>
                    </h3>
                    <span class="badge badge-info">
                        <?php echo mysqli_num_rows($result); ?> kegiatan terjadwal
                    </span>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result) > 0):
                        $jadwal_per_hari = [];
                        while ($jadwal = mysqli_fetch_assoc($result)) {
                            $tanggal = $jadwal['tanggal'];
                            if (!isset($jadwal_per_hari[$tanggal])) {
                                $jadwal_per_hari[$tanggal] = [];
                            }
                            $jadwal_per_hari[$tanggal][] = $jadwal;
                        }

                        foreach ($jadwal_per_hari as $tanggal => $jadwal_hari):
                            $hari_ini = date('Y-m-d') == $tanggal;
                    ?>
                            <div class="jadwal-hari" style="margin-bottom: 30px;">
                                <div style="background: <?php echo $hari_ini ? '#e3f2fd' : '#f8f9fc'; ?>; 
                                     padding: 10px 15px; 
                                     border-radius: 5px;
                                     border-left: 4px solid <?php echo $hari_ini ? '#2196f3' : '#4e73df'; ?>;">
                                    <h4 style="margin: 0; color: #5a5c69;">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('l, d F Y', strtotime($tanggal)); ?>
                                        <?php if ($hari_ini): ?>
                                            <span class="badge badge-success">HARI INI</span>
                                        <?php endif; ?>
                                    </h4>
                                </div>

                                <div style="margin-top: 15px; padding-left: 20px;">
                                    <?php foreach ($jadwal_hari as $item): ?>
                                        <div class="jadwal-item"
                                            style="display: flex; 
                                        align-items: center; 
                                        padding: 12px; 
                                        margin-bottom: 10px; 
                                        background: white; 
                                        border-radius: 5px;
                                        border: 1px solid #e3e6f0;">
                                            <div style="min-width: 80px; text-align: center;">
                                                <div style="font-size: 1.2rem; font-weight: bold; color: #4e73df;">
                                                    <?php echo date('H:i', strtotime($item['waktu'])); ?>
                                                </div>
                                                <div style="font-size: 0.8rem; color: #858796;">WIB</div>
                                            </div>

                                            <div style="flex: 1; padding: 0 15px;">
                                                <div style="font-weight: 600; color: #5a5c69;">
                                                    <?php echo htmlspecialchars($item['kegiatan']); ?>
                                                </div>
                                                <div style="margin-top: 5px; color: #858796; font-size: 0.9rem;">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($item['lokasi']); ?>
                                                    | <i class="fas fa-user"></i> <?php echo htmlspecialchars($item['penanggung_jawab']); ?>
                                                    <?php if ($item['keterangan']): ?>
                                                        | <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($item['keterangan']); ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <?php if (isAdmin()): ?>
                                                <div style="min-width: 100px; text-align: right;">
                                                    <a href="../admin/edit_jadwal.php?id=<?php echo $item['id']; ?>"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="../proses/proses_jadwal.php?action=delete&id=<?php echo $item['id']; ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin hapus jadwal ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Tidak ada jadwal untuk <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kalender Mini -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-check"></i> Kalender KKN</h3>
                </div>
                <div class="card-body">
                    <div id="calendar-mini" style="max-width: 300px; margin: 0 auto;"></div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Kalender Mini
        const calendar = document.getElementById('calendar-mini');
        const currentDate = new Date();
        const currentMonth = currentDate.getMonth();
        const currentYear = currentDate.getFullYear();

        // Tampilkan kalender sederhana
        function renderMiniCalendar() {
            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const daysInMonth = lastDay.getDate();

            let html = '<div style="text-align: center; margin-bottom: 15px;">';
            html += `<h4>${currentDate.toLocaleString('id-ID', { month: 'long', year: 'numeric' })}</h4>`;
            html += '</div>';

            // Hari
            html += '<div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px;">';

            // Header hari
            const days = ['M', 'S', 'S', 'R', 'K', 'J', 'S'];
            days.forEach(day => {
                html += `<div style="text-align: center; font-weight: bold; color: #4e73df;">${day}</div>`;
            });

            // Tanggal kosong sebelum hari pertama
            for (let i = 0; i < firstDay.getDay(); i++) {
                html += '<div></div>';
            }

            // Tanggal
            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const isToday = dateStr === '<?php echo date("Y-m-d"); ?>';
                const isKKNDate = dateStr >= '2025-12-23' && dateStr <= '2026-02-04';

                let dayClass = 'calendar-day';
                if (isToday) {
                    dayClass += ' today';
                }
                if (isKKNDate) {
                    dayClass += ' kkn-day';
                }

                html += `<div style="text-align: center; padding: 8px; 
                          border-radius: 50%; 
                          background: ${isToday ? '#4e73df' : (isKKNDate ? '#e3f2fd' : '#f8f9fc')}; 
                          color: ${isToday ? 'white' : (isKKNDate ? '#4e73df' : '#5a5c69')}; 
                          font-weight: ${isToday || isKKNDate ? 'bold' : 'normal'};"
                          title="${dateStr}">
                          ${day}
                        </div>`;
            }

            html += '</div>';
            calendar.innerHTML = html;
        }

        renderMiniCalendar();
    </script>
    <!-- Tambahkan sebelum </body> di jadwal.php -->
    <script src="../assets/js/sidebar.js"></script>
    <script>
        // Fungsi untuk jadwal
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Jadwal page loaded');

            // Filter by date
            const filterDate = document.getElementById('filterTanggal');
            if (filterDate) {
                filterDate.addEventListener('change', function() {
                    this.form.submit();
                });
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