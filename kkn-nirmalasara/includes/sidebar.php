<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h2>KKN NIRMALASARA</h2>
        <p>Kelompok 70 - UIN Malang</p>
        <p style="font-size: 0.7rem; margin-top: 5px;">Desa Plandi, Wonosari</p>
    </div>

    <ul class="sidebar-nav">
        <!-- DASHBOARD: Pastikan href BENAR -->
        <li class="nav-item">
            <a href="../dashboard.php"
                class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <!-- PAGES: Pastikan path benar -->
        <li class="nav-item">
            <a href="struktur.php"
                class="nav-link <?php echo ($current_page == 'struktur.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-users"></i>
                Struktur Tim
            </a>
        </li>

        <li class="nav-item">
            <a href="pengumuman.php"
                class="nav-link <?php echo ($current_page == 'pengumuman.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-bullhorn"></i>
                Pengumuman
            </a>
        </li>

        <li class="nav-item">
            <a href="jadwal.php"
                class="nav-link <?php echo ($current_page == 'jadwal.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-calendar-alt"></i>
                Jadwal Kegiatan
            </a>
        </li>

        <li class="nav-item">
            <a href="absensi.php"
                class="nav-link <?php echo ($current_page == 'absensi.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-clipboard-check"></i>
                Absensi
            </a>
        </li>

        <li class="nav-item">
            <a href="keuangan.php"
                class="nav-link <?php echo ($current_page == 'keuangan.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                Keuangan
            </a>
        </li>

        <li class="nav-item">
            <a href="https://drive.google.com/drive/folders/1pyi-TU81HWJAY1Ls_99aMeUtiPctP_Q4" target="_blank" class="nav-link">
                <i class="nav-icon fas fa-folder"></i>
                Google Drive
            </a>
        </li>

        <li class="nav-item">
            <a href="../logout.php" class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                Logout
            </a>
        </li>
    </ul>

    <div class="user-info">
        <p><i class="fas fa-user"></i> <?php echo $_SESSION['username'] ?? 'Guest'; ?></p>
        <p>
            <span class="badge <?php echo isAdmin() ? 'badge-success' : 'badge-info'; ?>">
                <?php echo isAdmin() ? 'Admin' : 'Tamu'; ?>
            </span>
        </p>
        <?php if (isset($_SESSION['login_time'])): ?>
            <p style="font-size: 0.8rem; opacity: 0.7;">
                Login: <?php echo date('H:i', strtotime($_SESSION['login_time'])); ?>
            </p>
        <?php endif; ?>
    </div>
</nav>