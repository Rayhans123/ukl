<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php?from=admin");
    exit();
}

include '../koneksi.php';

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id_produk, nama_produk, harga, stok, gambar FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php");
    exit();
}

$success = $error = '';
$debug = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $harga = filter_var($_POST['harga'] ?? 0, FILTER_VALIDATE_FLOAT);
    $stok  = filter_var($_POST['stok'] ?? 0, FILTER_VALIDATE_INT);

    if (empty($nama) || $harga === false || $harga <= 0 || $stok === false || $stok < 0) {
        $error = "Data tidak valid: Nama harus diisi, harga dan stok harus angka positif!";
    } else {
        // Handle upload gambar
        $gambar_baru = $data['gambar']; // default: gambar lama

        if (!empty($_FILES['gambar']['name'])) {
            $allowed_ext  = ['jpg', 'jpeg', 'png', 'webp'];
            $max_size     = 2 * 1024 * 1024; // 2 MB
            $file_name    = $_FILES['gambar']['name'];
            $file_tmp     = $_FILES['gambar']['tmp_name'];
            $file_size    = $_FILES['gambar']['size'];
            $file_error   = $_FILES['gambar']['error'];
            $file_ext     = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($file_error !== UPLOAD_ERR_OK) {
                $error = "Gagal mengupload gambar (kode error: $file_error).";
            } elseif (!in_array($file_ext, $allowed_ext, true)) {
                $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.";
            } elseif ($file_size > $max_size) {
                $error = "Ukuran gambar maksimal 2 MB.";
            } else {
                // Path filesystem dari file ini: c:/xampp3/htdocs/skyray/produk/edit.php
                // -> ../uploads adalah c:/xampp3/htdocs/skyray/uploads
                $upload_dir = __DIR__ . '/../uploads/';

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $nama_file = 'produk_' . $id . '_' . time() . '.' . $file_ext;
                $tujuan    = $upload_dir . $nama_file;

                if (is_uploaded_file($file_tmp) && move_uploaded_file($file_tmp, $tujuan)) {
                    // Pastikan file benar-benar ada sebelum update DB
                    if (file_exists($tujuan)) {
                        // Hapus gambar lama jika ada
                        if (!empty($data['gambar'])) {
                            $gambar_lama = $upload_dir . $data['gambar'];
                            if (file_exists($gambar_lama)) {
                                unlink($gambar_lama);
                            }
                        }
                        // Simpan nama file saja (home.php/homeuser.php pakai: uploads/<gambar>)
                        $gambar_baru = $nama_file;
                    } else {
                        $error = "Upload diproses tapi file tidak ditemukan di server (tujuan: {$tujuan}).";
                    }
                } else {
                    $error = "Gagal menyimpan gambar ke server (upload tidak valid / move_uploaded_file gagal).";
                }
            }
        }

        if (empty($error)) {
            // Pastikan gambar yang tersimpan benar-benar filename (bukan kosong/0)
            // Jika user tidak mengupload gambar baru, gambar_baru tetap nilai dari DB awal.
            if (empty($gambar_baru) || (string)$gambar_baru === '0') {
                $gambar_baru = $data['gambar'];
            }

            $stmt = mysqli_prepare($conn, "UPDATE produk SET nama_produk = ?, harga = ?, stok = ?, gambar = ? WHERE id_produk = ?");
            mysqli_stmt_bind_param($stmt, "sdiis", $nama, $harga, $stok, $gambar_baru, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?success=Produk berhasil diupdate!");
                exit();
            } else {
                $error = "Gagal mengupdate produk: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
            exit();
        } else {
            $error = "Gagal mengupdate produk: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SkyRay Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .preview-gambar {
            display: block;
            max-width: 200px;
            max-height: 200px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            object-fit: cover;
        }
        .preview-gambar.hidden { display: none; }
        .label-gambar { font-size: 0.85em; color: #666; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Produk: <?= htmlspecialchars($data['nama_produk']) ?></h1>
            <nav>
                <a href="index.php" class="btn">Kembali ke Daftar</a>
            </nav>
        </header>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Nama Produk:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama_produk']) ?>" required><br><br>

            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="0.01" min="0" value="<?= htmlspecialchars($_POST['harga'] ?? $data['harga']) ?>" required><br><br>

            <label>Stok:</label>
            <input type="number" name="stok" min="0" value="<?= htmlspecialchars($_POST['stok'] ?? $data['stok']) ?>" required><br><br>

            <label>Gambar Produk:</label><br>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"><br>

            <button type="submit">Update Produk</button>
        </form>
    </div>

    <script>
        // Preview gambar tidak wajib. Script sebelumnya referensi ID yang tidak ada.
    </script>

</body>
</html>
