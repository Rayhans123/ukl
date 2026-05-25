<?php
include 'koneksi.php';

/* APPROVE */
if (isset($_GET['approve'])) {

    $id = $_GET['approve'];

    mysqli_query($conn, "
    UPDATE request_barang 
    SET status='Disetujui'
    WHERE id='$id'
    ");

    header("Location: admin_request.php");
}

/* REJECT */
if (isset($_GET['reject'])) {

    $id = $_GET['reject'];

    mysqli_query($conn, "
    UPDATE request_barang 
    SET status='Ditolak'
    WHERE id='$id'
    ");

    header("Location: admin_request.php");
}

$data = mysqli_query($conn, "
SELECT request_barang.*, users.username
FROM request_barang
JOIN users ON request_barang.customer_id = users.id
ORDER BY request_barang.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Request Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">

<h2>Data Request Barang</h2>

<table>

    <tr>
        <th>User</th>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)) : ?>

    <tr>

        <td><?= $row['username'] ?></td>
        <td><?= $row['nama_barang'] ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td><?= $row['keterangan'] ?></td>

        <td>
            <?php if($row['status'] == 'Pending'): ?>
                <span class="pending">Pending</span>

            <?php elseif($row['status'] == 'Disetujui'): ?>
                <span class="approve">Disetujui</span>

            <?php else: ?>
                <span class="reject">Ditolak</span>
            <?php endif; ?>
        </td>

        <td>

            <?php if($row['status'] == 'Pending'): ?>

                <a class="btn-approve"
                href="?approve=<?= $row['id'] ?>">
                Approve
                </a>

                <a class="btn-reject"
                href="?reject=<?= $row['id'] ?>">
                Reject
                </a>

            <?php else: ?>

                -

            <?php endif; ?>

        </td>


    </tr>


    <?php endwhile; ?>

</table>

<div style="margin-top: 20px;">
    <a href="home.php" class="btn-pertama">Kembali ke Home</a>    
</div>


</div>

</body>
</html>