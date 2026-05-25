<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php?from=admin");
    exit();
}

include 'koneksi.php';

// Update status
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $aksi_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($aksi_id) {
        $status_baru = $_GET['aksi'] === 'selesai' ? 'delivered' : 'cancelled';
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status_baru, $aksi_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: histori.php");
    exit();
}

// Ambil semua transaksi
$result = mysqli_query($conn, "
    SELECT o.id, o.total, o.status, o.created_at, u.username, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Transaksi - SkyRay Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Histori Transaksi</h1>
        <nav><a href="index.php" class="btn">Kembali</a></nav>
    </header>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
            <td><span class="badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
            <td><?= $row['created_at'] ?></td>
            <td class="aksi-links">
    <?php if ($row['status'] === 'pending'): ?>
        <a href="?aksi=selesai&id=<?= $row['id'] ?>" class="btn-selesai" onclick="return confirm('Tandai selesai?')"> Selesai</a>
        <a href="?aksi=batal&id=<?= $row['id'] ?>" class="btn-batal" onclick="return confirm('Batalkan?')"> Batal </a>
    <?php else: ?>
        -
    <?php endif; ?>
</td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>