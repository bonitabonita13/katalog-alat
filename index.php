<?php 
include 'init.php'; 

// --- LOGIKA PAGINATION ---
$limit = 10; // Sesuai dengan "Show 10 entries" di gambar
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$result_total = mysqli_query($conn, "SELECT id FROM katalog_alat");
$total = mysqli_num_rows($result_total);
$pages = ceil($total / $limit);

$query = mysqli_query($conn, "SELECT * FROM katalog_alat LIMIT $start, $limit");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MLFRP - Katalog Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #dee2e6; overflow-y: auto; z-index: 1000; }
        .sidebar-brand { padding: 25px; font-weight: bold; font-size: 28px; text-align: center; color: #333; border-bottom: 1px solid #eee; }
        .nav-link { color: #555; padding: 12px 25px; display: flex; align-items: center; font-size: 15px; border-left: 4px solid transparent; }
        .nav-link:hover { background: #f8f9fa; color: #3b71ca; }
        .nav-link.active { background: #eef3ff; color: #3b71ca; border-left: 4px solid #3b71ca; font-weight: 600; }
        .nav-link i { margin-right: 15px; font-size: 18px; }
        .logout-link { color: #dc3545 !important; margin-top: 20px; border-top: 1px solid #eee; }

        /* Content Styling */
        .header-bar { margin-left: 260px; background: #3b71ca; color: white; padding: 15px 30px; font-size: 18px; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .main-content { margin-left: 260px; padding: 30px; }
        
        /* Table & Card Styling */
        .card-container { background: #fff; border-radius: 8px; padding: 25px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table thead { background-color: #fcfcfc; }
        .btn-action { padding: 5px 12px; font-size: 14px; border-radius: 5px; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">MLFRP</div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link" href="#"><i class="bi bi-gear"></i> Master</a>
        <a class="nav-link active" href="index.php"><i class="bi bi-box"></i> Katalog Alat</a>
        <a class="nav-link" href="#"><i class="bi bi-calendar-check"></i> Kalender Ketersediaan</a>
        <a class="nav-link" href="#"><i class="bi bi-book"></i> Ensiklopedia Rumus</a>
        <a class="nav-link" href="#"><i class="bi bi-folder2-open"></i> Repositori Publik</a>
        <a class="nav-link" href="#"><i class="bi bi-trophy"></i> Hall Of Fame</a>
        <a class="nav-link" href="#"><i class="bi bi-info-circle"></i> Info Event</a>
        <a class="nav-link" href="#"><i class="bi bi-download"></i> Download Modul</a>
        <a class="nav-link logout-link" href="#"><i class="bi bi-box-arrow-left"></i> Log out</a>
    </nav>
</div>

<div class="header-bar">DASHBOARD</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Katalog Alat</h2>
        <a href="tambah.php" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tambah Alat
        </a>
    </div>

    <div class="card-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2">
                <span>Show</span>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                </select>
                <span>entries</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span>Search:</span>
                <input type="text" class="form-control form-control-sm">
            </div>
        </div>

        <table class="table table-bordered align-middle text-center mt-3">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Barang</th>
                    <th>Gambar Barang</th>
                    <th width="300">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $start + 1; while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="text-start ps-4"><?= $row['nama_barang']; ?></td>
                    <td>
                        <img src="uploads/<?= $row['gambar']; ?>" height="65" class="rounded shadow-sm border" 
                             onerror="this.src='https://via.placeholder.com/65?text=No+Img'">
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn-action btn btn-primary btn-sm">
                                <i class="bi bi-file-earmark-text"></i> Detail
                            </a>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn-action btn btn-warning btn-sm text-dark">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="proses.php?hapus=<?= $row['id']; ?>" class="btn-action btn btn-danger btn-sm" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus <?= $row['nama_barang']; ?>?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <p class="mb-0 text-muted">
                Showing <?= $start+1 ?> to <?= min($start+$limit, $total) ?> of <?= $total ?> entries
            </p>
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?halaman=<?= $page - 1 ?>">Previous</a>
                    </li>
                    <?php for($i=1; $i<=$pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?halaman=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?halaman=<?= $page + 1 ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>