<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_baru = $_POST['password_baru'];

    if (!empty($password_baru)) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$password_hash' WHERE id=$customer_id");
        $success = "Password berhasil diupdate!";
    } else {
        $success = "Tidak ada perubahan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="assets/profle.css">
</head>
<body>

<div>


<form method="POST" class="box-ganti-password">
    <h2 class=profile-container>Ganti Password</h2>

<?php if (isset($success)): ?>
    <p style="color:green"><?= $success ?></p>
<?php endif; ?>

    <p><strong>Username:</strong> <?= $_SESSION['customer'] ?></p>

    <label>Password Baru</label><br>
    <input type="password" name="password_baru" required><br><br>

    <button type="submit">Simpan</button>
    <a href="homeuser.php">Kembali</a>
</form>
</div>

</div>
</body>
</html> 