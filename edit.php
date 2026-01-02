<?php 
include 'init.php'; 

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM katalog_alat WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan
if (!$data) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Katalog Alat - MLFRP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; margin: 0; font-family: sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #ececec; position: fixed; border-right: 1px solid #ddd; }
        .sidebar-brand { padding: 20px; font-weight: bold; background: #fff; text-align: center; border-bottom: 2px solid #ddd; }
        .brand-icon { color: #3b71ca; margin-right: 8px; }
        .nav-link { color: #444; padding: 12px 25px; display: flex; align-items: center; text-decoration: none; }
        .nav-link i { margin-right: 12px; color: #3b71ca; }
        .header { margin-left: 260px; background: #3b71ca; color: white; padding: 15px 30px; font-weight: bold; }
        .main-content { margin-left: 260px; padding: 40px; }
        
        .card-edit { background: white; padding: 30px; border-radius: 8px; border: 1px solid #ddd; max-width: 700px; margin: 0 auto; }
        .btn-save { background: #3b71ca; color: white; border-radius: 5px; padding: 8px 25px; border: none; }
        .btn-cancel { background: #6c757d; color: white; border-radius: 5px; padding: 8px 25px; text-decoration: none; }
        .current-img { border: 1px solid #ddd; padding: 5px; border-radius: 5px; margin-bottom: 10px; display: block; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><i class="bi bi-box-fill brand-icon"></i> MLFRP</div>
    <nav class="nav flex-column mt-2">
        <a class="nav-link active" href="index.php"><i class="bi bi-box"></i> Katalog Alat</a>
        <a class="nav-link" href="#"><i class="bi bi-calendar-event"></i> Kalender Ketersediaan</a>
        <a class="nav-link" href="#"><i class="bi bi-journal-text"></i> Ensiklopedia Rumus</a>
        <a class="nav-link" href="#"><i class="bi bi-download"></i> Download Modul</a>
    </nav>
</div>

<div class="header">DASHBOARD</div>

<div class="main-content">
    <h2 class="text-center fw-bold mb-4">Edit Katalog Alat</h2>

    <div class="card-edit shadow-sm">
        <form action="proses.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Gambar Saat Ini</label>
                <img src="uploads/<?= $data['gambar']; ?>" height="100" class="current-img" onerror="this.src='https://via.placeholder.com/100?text=No+Image'">
                <label class="form-label fw-bold">Ganti Gambar (Kosongkan jika tidak diganti)</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi Barang</label>
                <textarea name="deskripsi" class="form-control" rows="5" required><?= $data['deskripsi']; ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn-cancel">Batal</a>
                <button type="submit" name="edit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>