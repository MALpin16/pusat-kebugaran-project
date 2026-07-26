<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi client
require_once __DIR__ . '/../../middleware/client.php';

$id_paket = $_GET['id_paket'];
$id_user = $_SESSION['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT
    members.*,
    membership_packages.nama_paket
FROM members
JOIN membership_packages
    ON members.id_paket = membership_packages.id_paket WHERE id_member='$id_user'"
);

$queryPaket = mysqli_query($koneksi, "SELECT * FROM membership_packages");

$user = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $tglLahir = $_POST['tgl-lahir'];
    $noHP = $_POST['no-hp'];
    $profil = $_POST['profil'];
    $alamat = $_POST['alamat'];

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM members WHERE nama='$nama'"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Nama sudah digunakan');
            window.history.back();
        </script>";
        exit;
    }

    $query = "INSERT INTO members 
    (nama, jenis_kelamin, tanggal_lahir, no_hp, profil, alamat, )
     VALUES ('$nama','$gender','$tglLahir','$noHP','$profil','$alamat')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Pembelian membership berhasil');
            window.location='index.php';
        </script>";
    } else {
        echo "<script>
            alert('Pembelian gagal');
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
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
    <title>Daftar Membership</title>
</head>

<body>
    <form method="POST">
        Nama:
        <input type="text" name="nama" required><br><br>
        Jenis Kelamin:
        <select name="gender">
            <option value="L" ?>L</option>
            <option value="P">P</option>
        </select><br><br>
        Tanggal Lahir:
        <input type="date" name="tgl-lahir" required><br><br>
        Nomor HP:
        <input type="text" name="no-hp" required><br><br>
        Foto Profil:
        <input type="file" name="profil" required><br><br>
        Alamat:
        <input type="text" name="alamat" required><br><br>
        Paket:
        <select name="membership">
            <?php while ($paket = mysqli_fetch_assoc($queryPaket)) : ?>
                <option value="<?= $paket['id_paket'] ?>" <?= $paket['id_paket'] == $id_paket ? 'selected' : '' ?>>
                    <?= $paket['nama_paket'] ?></option>
            <?php endwhile; ?>
        </select><br><br>
        <button type=" submit" name="submit">Beli</button>
    </form>
</body>

</html>