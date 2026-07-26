<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';
require __DIR__ . '/../layouts/sidebar.php';

$id = $_GET['id_member'];

$query = mysqli_query(
    $koneksi,
    "SELECT
        members.*,
        membership_packages.nama_paket
    FROM members
    JOIN membership_packages
        ON members.id_paket = membership_packages.id_paket WHERE id_member='$id'"
);

$queryPaket = mysqli_query($koneksi, "SELECT * FROM membership_packages");

$member = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $tglLahir = $_POST['tgl-lahir'];
    $noHP = $_POST['no-hp'];
    $alamat = $_POST['alamat'];
    $tglDaftar = $_POST['tgl-daftar'];
    $membership = $_POST['membership'];
    $status = $_POST['status'];
    $tglBerakhir = $_POST['tgl-berakhir'];

    $update = mysqli_query($koneksi, "UPDATE members SET 
    nama='$nama',
    jenis_kelamin='$gender',
    tanggal_lahir='$tglLahir',
    no_hp='$noHP',
    alamat='$alamat',
    tanggal_daftar='$tglDaftar',
    id_paket='$membership',
    status_membership='$status',
    tanggal_berakhir='$tglBerakhir'
    WHERE id_member='$id'");

    if ($update) {
        echo "<script>
            alert('Data Member berhasil diupdate');
            window.location='members.php';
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
    <title>Edit Data Member</title>
</head>

<body>
    <div class="container-form">
        <form method="POST">
            Nama:
            <input type="text" name="nama" required value="<?= $member['nama'] ?>"><br><br>
            Jenis Kelamin:
            <select name="gender">
                <option value="L" <?= $member['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>L</option>
                <option value="P" <?= $member['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>P</option>
            </select><br><br>
            Tanggal Lahir:
            <input type="date" name="tgl-lahir" required value="<?= $member['tanggal_lahir'] ?>"><br><br>
            Nomor HP:
            <input type="text" name="no-hp" required value="<?= $member['no_hp'] ?>"><br><br>
            Alamat:
            <input type="text" name="alamat" required value="<?= $member['alamat'] ?>"><br><br>
            Tanggal Daftar:
            <input type="date" name="tgl-daftar" required value="<?= $member['tanggal_daftar'] ?>"><br><br>
            Paket:
            <select name="membership">
                <?php while ($paket = mysqli_fetch_assoc($queryPaket)) : ?>
                    <option value="<?= $paket['id_paket'] ?>" <?= $paket['id_paket'] == $member['id_paket'] ? 'selected' : '' ?>>
                        <?= $paket['nama_paket'] ?></option>
                <?php endwhile; ?>
            </select><br><br>
            Status:
            <select name="status">
                <option value="Aktif" <?= $member['status_membership'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Expired" <?= $member['status_membership'] == 'Expired' ? 'selected' : '' ?>>Expired</option>
            </select><br><br>
            Berlaku Sampai:
            <input type="date" name="tgl-berakhir" required value="<?= $member['tanggal_berakhir'] ?>"><br><br>
            <button name="update" class="tambah-btn">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>