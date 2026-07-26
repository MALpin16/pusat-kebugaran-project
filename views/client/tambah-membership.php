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
    ON members.id_paket = membership_packages.id_paket WHERE id_user='$id_user'"
);

$queryPaket = mysqli_query($koneksi, "SELECT * FROM membership_packages");

$user = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $tglLahir = $_POST['tgl-lahir'];
    $noHP = $_POST['no-hp'];
    $alamat = $_POST['alamat'];
    $paketMembership = $_POST['membership'];

    $namaFile = $_FILES['profil']['name'];
    $ukuranFile = $_FILES['profil']['size'];
    $tmpFile = $_FILES['profil']['tmp_name'];
    $error = $_FILES['profil']['error'];

    if ($error === 4) {
        echo "<script>
        alert('Pilih foto profil terlebih dahulu!'); 
        window.history.back();
        </script>";
        exit;
    }

    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file  = explode('.', $namaFile);
    $ekstensi_file  = strtolower(end($ekstensi_file));
    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>
        alert('Format foto harus berupa JPG, JPEG, atau PNG!');
        window.history.back();
        </script>";
        exit;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>
        alert('Ukuran berkas terlalu besar! Maksimal 2MB.');
        window.history.back();
        </script>";
        exit;
    }

    $folderUpload = __DIR__ . '/../../assets/img/';

    // 4. Deklarasi Nama Baru (Mencegah Overwrite & Collision File)
    $nama_file_baru = uniqid() . '.' . $ekstensi_file;
    // 5. Membuat direktori uploads jika belum ada
    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0755, true);
    }

    $folder_tujuan = $folderUpload . $nama_file_baru;
    if (!move_uploaded_file($tmpFile, $folder_tujuan)) {
        die("Upload gagal");
    }

    $tglDaftar = date('Y-m-d');
    $status = "Aktif";

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM members WHERE id_user='$id_user'"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Anda sudah menjadi member');
            window.history.back();
        </script>";
        exit;
    }

    $durasiPaket = mysqli_query(
        $koneksi,
        "SELECT durasi_hari
        FROM membership_packages
        WHERE id_paket='$paketMembership'"
    );

    $durasi = mysqli_fetch_assoc($durasiPaket);
    $durasiHari = $durasi['durasi_hari'];
    $tglBerakhir = date(
        'Y-m-d',
        strtotime("+$durasiHari Hari")
    );

    $query = "INSERT INTO members 
    (nama, jenis_kelamin, tanggal_lahir, no_hp, profil, alamat, id_paket, id_user, tanggal_daftar, tanggal_berakhir, status_membership )
     VALUES ('$nama','$gender','$tglLahir','$noHP','$nama_file_baru','$alamat','$paketMembership','$id_user', '$tglDaftar', '$tglBerakhir', '$status')";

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
    <div class="container-form">
        <form method="POST" enctype="multipart/form-data">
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
            <button class="beli-btn" type=" submit" name="submit">Beli</button>
        </form>
    </div>
</body>

</html>