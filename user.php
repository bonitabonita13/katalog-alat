<?php 
include 'config.php'; 
// Role dikunci sebagai user agar fitur admin tidak muncul
$role = 'user'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MLFRP - Katalog Alat (User)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --blue-primary: #3b71ca; --sidebar-bg: #f0f2f5; }
        body { background-color: #fff; font-family: 'Segoe UI', Arial, sans-serif; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid #ddd; z-index: 1000; }
        .logo-box { background: #fff; padding: 20px; text-align: center; font-size: 24px; font-weight: bold; border-bottom: 1px solid #ddd; }
        .menu-item { padding: 12px 25px; color: #444; text-decoration: none; display: flex; align-items: center; font-size: 14px; transition: 0.2s; }
        .menu-item i { margin-right: 15px; font-size: 18px; color: #666; }
        .menu-item:hover, .menu-item.active { background: #fff; color: var(--blue-primary); border-left: 4px solid var(--blue-primary); }
        .menu-item.active i { color: var(--blue-primary); }
        
        /* Main Content */
        .main { margin-left: 260px; min-height: 100vh; }
        .header { background: var(--blue-primary); color: white; padding: 15px 30px; font-size: 18px; font-weight: 500; letter-spacing: 1px; }
        .content { padding: 40px; }
        
        /* Table Styling */
        .card-container { background: white; border: 1px solid #e0e0e0; border-radius: 4px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-detail { background: #3B71CA; color: white; font-size: 12px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-box">MLFRP</div>
    <div class="mt-2">
        <a href="user.php" class="menu-item active"><i class="bi bi-box"></i> Katalog Alat</a>
        <a href="#" class="menu-item"><i class="bi bi-calendar-event"></i> Kalender Ketersediaan</a>
        <a href="#" class="menu-item"><i class="bi bi-journal-text"></i> Ensiklopedia Rumus</a>
        <a href="#" class="menu-item"><i class="bi bi-hdd-network"></i> Repositori Publik</a>
        <a href="#" class="menu-item"><i class="bi bi-bank"></i> Hall Of Fame</a>
        <a href="#" class="menu-item"><i class="bi bi-info-circle"></i> Info Event</a>
        <a href="#" class="menu-item"><i class="bi bi-download"></i> Download Modul</a>
        <a href="#" class="menu-item text-danger border-top mt-3"><i class="bi bi-box-arrow-left"></i> Log out</a>
    </div>
</div>

<div class="main">
    <div class="header">DASHBOARD</div>
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0">Katalog Alat</h2>
            </div>

        <div class="card-container">
            <div class="d-flex justify-content-between mb-3">
                <div class="text-muted">Show 
                    <select class="form-select form-select-sm d-inline-block w-auto">
                        <option>10</option>
                    </select> entries
                </div>
                <div class="d-flex align-items-center">
                    Search: <input type="text" class="form-control form-control-sm ms-2" style="width: 200px;">
                </div>
            </div>

            <table class="table table-bordered align-middle">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Barang</th>
                        <th>Gambar Barang</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM katalog_alat");
                    $no = 1;
                    while($row = mysqli_fetch_assoc($res)):
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $row['nama_barang']; ?></td>
                        <td class="text-center">
                            <img src="uploads/<?= $row['gambar']; ?>" height="70" alt="img" onerror="this.src='https://via.placeholder.com/70'">
                        </td>
                        <td class="text-center">
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-detail px-4">
                                <i class="bi bi-file-text"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($res) == 0): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Data tidak ditemukan</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">Showing 1 to <?= mysqli_num_rows($res) ?> of <?= mysqli_num_rows($res) ?> entries</div>
                <nav>
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>