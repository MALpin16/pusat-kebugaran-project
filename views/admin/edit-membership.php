<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';
require __DIR__ . '/../layouts/sidebar.php';

$id = $_GET['id_paket'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM membership_packages WHERE id_paket='$id'"
);

$membership = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $namaPaket = $_POST['nama-paket'];
    $durasiHari = $_POST['durasi-hari'];
    $harga = $_POST['harga'];

    $update = mysqli_query($koneksi, "UPDATE membership_packages SET 
    nama_paket='$namaPaket',
    durasi_hari='$durasiHari',
    harga='$harga' WHERE id_paket='$id'");

    if ($update) {
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='membership.php';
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
    <title>Edit membershipship</title>
</head>

<body>
    <div class="container-form">
        <form method="POST">
            Nama Paket:
            <input type="text" name="nama-paket" required value="<?= $membership['nama_paket'] ?>"><br><br>
            Durasi Hari:
            <input type="number" name="durasi-hari" required value="<?= $membership['durasi_hari'] ?>"><br><br>
            Harga:
            <input type="number" name="harga" required value="<?= $membership['harga'] ?>"><br><br>

            <button name="update" class="tambah-btn">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>