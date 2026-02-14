<?php
require_once '../config/auth.php';
requireLogin();
require_once '../config/database.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Ambil total pengumuman
$query_total = "SELECT COUNT(*) as total FROM pengumuman";
$result_total = mysqli_query($conn, $query_total);
$total_pengumuman = mysqli_fetch_assoc($result_total)['total'];
$total_pages = ceil($total_pengumuman / $limit);

// Ambil pengumuman dengan pagination
$query = "SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Proses pencarian
$search = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM pengumuman 
              WHERE judul LIKE '%$search%' OR isi LIKE '%$search%' 
              ORDER BY tanggal DESC";
    $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - KKN Nirmalasara 70</title>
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
                <h1><i class="fas fa-bullhorn"></i> Pengumuman KKN</h1>
                <ul class="breadcrumb">
                    <li><a href="../dashboard.php">Dashboard</a> /</li>
                    <li class="breadcrumb-item active">Pengumuman</li>
                </ul>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Pengumuman berhasil <?php echo $_GET['success']; ?>!
                </div>
            <?php endif; ?>

            <!-- Search & Filter -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="form-row">
                        <div class="form-col">
                            <div class="input-group">
                                <input type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari pengumuman..."
                                    value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                                <?php if ($search): ?>
                                    <a href="pengumuman.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (isAdmin()): ?>
                            <div class="form-col">
                                <a href="../admin/tambah_pengumuman.php" class="btn btn-success">
                                    <i class="fas fa-plus"></i> Tambah Pengumuman Baru
                                </a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Daftar Pengumuman -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Daftar Pengumuman</h3>
                    <span class="badge badge-info">Total: <?php echo $total_pengumuman; ?> pengumuman</span>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($pengumuman = mysqli_fetch_assoc($result)):
                            $badge_class = '';
                            $badge_text = '';
                            switch ($pengumuman['kategori']) {
                                case 'penting':
                                    $badge_class = 'badge-danger';
                                    $badge_text = 'PENTING';
                                    break;
                                case 'rapat':
                                    $badge_class = 'badge-warning';
                                    $badge_text = 'RAPAT';
                                    break;
                                default:
                                    $badge_class = 'badge-info';
                                    $badge_text = 'INFO';
                            }
                        ?>
                            <div class="pengumuman-item" id="peng-<?php echo $pengumuman['id']; ?>"
                                style="border-left: 4px solid #4e73df; padding: 15px; margin-bottom: 20px; background: #f8f9fc;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <h4 style="margin: 0; color: #5a5c69;">
                                        <?php echo htmlspecialchars($pengumuman['judul']); ?>
                                        <span class="badge <?php echo $badge_class; ?>" style="font-size: 0.7rem;">
                                            <?php echo $badge_text; ?>
                                        </span>
                                    </h4>
                                    <div style="color: #858796; font-size: 0.9rem;">
                                        <i class="far fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($pengumuman['tanggal'])); ?>
                                    </div>
                                </div>

                                <div style="margin: 10px 0; color: #6c757d;">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($pengumuman['penulis']); ?>
                                </div>

                                <div style="margin-top: 15px; padding: 10px; background: white; border-radius: 5px;">
                                    <?php echo nl2br(htmlspecialchars($pengumuman['isi'])); ?>
                                </div>

                                <?php if (isAdmin()): ?>
                                    <div style="margin-top: 15px; text-align: right;">
                                        <a href="../admin/edit_pengumuman.php?id=<?php echo $pengumuman['id']; ?>"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="../proses/proses_pengumuman.php?action=delete&id=<?php echo $pengumuman['id']; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin hapus pengumuman ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>

                        <!-- Pagination -->
                        <?php if (!$search && $total_pages > 1): ?>
                            <nav style="margin-top: 30px;">
                                <ul style="display: flex; list-style: none; justify-content: center; gap: 5px;">
                                    <?php if ($page > 1): ?>
                                        <li>
                                            <a href="?page=<?php echo $page - 1; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-chevron-left"></i> Sebelumnya
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php
                                    $start_page = max(1, $page - 2);
                                    $end_page = min($total_pages, $page + 2);

                                    for ($i = $start_page; $i <= $end_page; $i++):
                                    ?>
                                        <li>
                                            <a href="?page=<?php echo $i; ?>"
                                                class="btn btn-sm <?php echo $i == $page ? 'btn-secondary' : 'btn-primary'; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                        <li>
                                            <a href="?page=<?php echo $page + 1; ?>" class="btn btn-sm btn-primary">
                                                Selanjutnya <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <?php if ($search): ?>
                                Tidak ditemukan pengumuman dengan kata kunci "<?php echo htmlspecialchars($search); ?>"
                            <?php else: ?>
                                Belum ada pengumuman.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <!-- Tambahkan sebelum </body> di pengumuman.php -->
    <script src="../assets/js/sidebar.js"></script>
    <script>
        // Fungsi untuk pengumuman
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Pengumuman page loaded');

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const pengumumanItems = document.querySelectorAll('.pengumuman-item');

            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();

                    pengumumanItems.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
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