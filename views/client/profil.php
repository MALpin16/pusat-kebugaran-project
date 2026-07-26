<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../middleware/middleware.php';
require_once __DIR__ . '/../../middleware/client.php';

require __DIR__ . '/../layouts/sidebar.php';
require __DIR__ . '/../../helpers/member.php';

$id = $_SESSION['id'];


$member = cekMember($koneksi, $id);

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

$user = mysqli_fetch_assoc($query);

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
    alamat='$alamat'
    WHERE id_member='$id'");

    if ($update) {
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='profil.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Client</title>
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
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
            <span><?= $member['tanggal_daftar'] ?></span><br><br>
            Paket:
            <span><?= $member['nama_paket'] ?></span><br><br>
            Status:
            <span><?= $member['status_membership'] == 'Aktif' ? 'Aktif' : 'Expired' ?></span><br><br>
            Berlaku Sampai:
            <span><?= $member['tanggal_berakhir'] ?></span><br><br>
            <button class="beli-btn" name="update">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>