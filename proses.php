<?php
include 'config.php';

// Tambah Data
if(isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    $desc = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    
    move_uploaded_file($tmp, "uploads/".$gambar);
    mysqli_query($conn, "INSERT INTO katalog_alat VALUES('', '$nama', '$gambar', '$desc')");
    header("location:index.php");
}

// Edit Data
if(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_barang'];
    $desc = $_POST['deskripsi'];
    
    if($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$gambar);
        mysqli_query($conn, "UPDATE katalog_alat SET nama_barang='$nama', deskripsi='$desc', gambar='$gambar' WHERE id='$id'");
    } else {
        mysqli_query($conn, "UPDATE katalog_alat SET nama_barang='$nama', deskripsi='$desc' WHERE id='$id'");
    }
    header("location:index.php");
}

// Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM katalog_alat WHERE id='$id'");
    header("location:index.php");
}
?>