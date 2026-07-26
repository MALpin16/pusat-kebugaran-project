<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

if (isset($_POST['submit'])) {
    $namaPaket = $_POST['nama-paket'];
    $durasiHari = $_POST['durasi-hari'];
    $harga = $_POST['harga'];

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM membership_packages WHERE nama_paket='$namaPaket' OR durasi_hari='$durasiHari'"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Nama Paket/Durasi Hari sudah digunakan');
            window.history.back();
        </script>";
        exit;
    }

    $query = "INSERT INTO membership_packages (nama_paket, durasi_hari, harga) VALUES ('$namaPaket','$durasiHari','$harga')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Paket berhasil ditambahkan');
            window.location='membership.php';
        </script>";
    } else {
        echo "<script>
            alert('Paket gagal ditambahkan');
            window.history.back();
        </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/admin.css">
    <title>Tambah Paket Membership</title>
</head>

<body>
    <div class="container-form">
        <form method="POST">
            Nama Paket:
            <input type="text" name="nama-paket" required><br><br>
            Durasi Hari:
            <input type="number" name="durasi-hari" required><br><br>
            Harga:
            <input type="number" name="harga" required><br><br>

            <button class="tambah-btn" type="submit" name="submit">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>