<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($conn, "INSERT INTO request_barang 
    (customer_id, nama_barang, jumlah, keterangan)
    VALUES
    ('$customer_id', '$nama_barang', '$jumlah', '$keterangan')");

    $success = "Request barang berhasil dikirim!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="card-request">
<h1 style="text-align: center;">Request Barang</h1>

    <?php if(isset($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" required>

        <label>Keterangan</label>
        <textarea name="keterangan"></textarea>

        <div>   
        <button type="submit" class="btn-pertama">Kirim Request</button>
        <a href="homeuser.php" class="btn-kedua">Kembali</a>
        </div>

    </form>
    

</div>

</body>
</html>