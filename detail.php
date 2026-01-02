<?php 
include 'init.php'; 

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 1;
$query = mysqli_query($conn, "SELECT * FROM katalog_alat WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Jika gambar tidak muncul, kita paksa path ke folder uploads
$path_gambar = "uploads/" . $data['gambar'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Katalog Alat - MLFRP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #ececec; position: fixed; border-right: 1px solid #ddd; }
        .sidebar-brand { padding: 20px; font-weight: 800; text-align: center; background: #fff; border-bottom: 2px solid #ddd; font-size: 24px; }
        .nav-link { color: #444; padding: 12px 25px; display: flex; align-items: center; font-size: 14px; }
        .nav-link i { margin-right: 12px; color: #3b71ca; font-size: 18px; }
        .nav-link.active { background: #fff; color: #3b71ca; font-weight: 600; }
        .header { margin-left: 260px; background: #3b71ca; color: white; padding: 16px 30px; font-weight: 600; font-size: 18px; }
        .main-content { margin-left: 260px; padding: 40px; }
        
        /* Box Detail Sesuai Gambar ke-5 */
        .detail-card { 
            background: white; 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            display: flex; 
            max-width: 900px; 
            margin: 0 auto;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .image-box { flex: 1; padding: 30px; border-right: 1px solid #eee; display: flex; align-items: center; justify-content: center; background: #fff; }
        .image-box img { max-width: 100%; height: auto; object-fit: contain; }
        .info-box { flex: 1.5; padding: 40px; }
        .info-box h2 { font-weight: 700; color: #333; margin-bottom: 20px; text-transform: capitalize; }
        .description-text { font-size: 14px; color: #555; line-height: 1.8; text-align: justify; }
        .btn-back { background: #6c757d; color: white; border-radius: 4px; padding: 8px 20px; text-decoration: none; display: inline-block; margin-top: 25px; font-size: 14px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><i class="bi bi-box-fill" style="color:#3b71ca"></i> MLFRP</div>
    <nav class="nav flex-column mt-2">
        <a class="nav-link active" href="index.php"><i class="bi bi-box"></i> Katalog Alat</a>
        <a class="nav-link" href="#"><i class="bi bi-calendar-event"></i> Kalender Ketersediaan</a>
        <a class="nav-link" href="#"><i class="bi bi-journal-text"></i> Ensiklopedia Rumus</a>
        <a class="nav-link" href="#"><i class="bi bi-folder2-open"></i> Repositori Publik</a>
        <a class="nav-link" href="#"><i class="bi bi-trophy"></i> Hall Of Fame</a>
        <a class="nav-link" href="#"><i class="bi bi-info-circle"></i> Info Event</a>
        <a class="nav-link" href="#"><i class="bi bi-download"></i> Download Modul</a>
        <a class="nav-link text-danger mt-3" href="#"><i class="bi bi-box-arrow-left"></i> Log out</a>
    </nav>
</div>

<div class="header">DASHBOARD</div>

<div class="main-content">
    <h1 class="text-center fw-bold mb-5">Detail Katalog Alat</h1>

    <div class="detail-card">
        <div class="image-box">
            <img src="<?php echo $path_gambar; ?>" alt="Detail Alat">
        </div>
        <div class="info-box">
            <h2><?php echo $data['nama_barang']; ?></h2>
            <div class="description-text">
                <?php echo nl2br($data['deskripsi']); ?>
            </div>
            <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

</body>
</html>