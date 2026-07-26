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
    "SELECT * FROM users WHERE id_user='$id'"
);

$user = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $username      = trim($_POST['username']);
    $passwordLama  = $_POST['password_lama'];
    $passwordBaru  = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi_password'];
    $cekUsername = mysqli_query(
        $koneksi,
        "SELECT * FROM users
        WHERE username='$username'
        AND id_user != '$id'"
    );
    if (mysqli_num_rows($cekUsername) > 0) {

        echo "<script>
            alert('Username sudah digunakan.');
            window.history.back();
        </script>";
        exit;
    }
    if (!empty($passwordBaru)) {
        if (!password_verify($passwordLama, $user['password'])) {
            echo "<script>
                alert('Password lama salah.');
                window.history.back();
            </script>";
            exit;
        }
        if ($passwordBaru != $konfirmasi) {
            echo "<script>
                alert('Konfirmasi password tidak sesuai.');
                window.history.back();
            </script>";
            exit;
        }

        $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

        $update = mysqli_query(
            $koneksi,
            "UPDATE users
            SET
                username='$username',
                password='$passwordHash'
            WHERE id_user='$id'"
        );
    } else {
        $update = mysqli_query(
            $koneksi,
            "UPDATE users
            SET username='$username'
            WHERE id_user='$id'"
        );
    }
    if ($update) {
        $_SESSION['username'] = $username;
        echo "<script>
            alert('Profil berhasil diperbarui.');
            window.location='profil.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal memperbarui profil.');
            window.history.back();
        </script>";
        exit;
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
            Username:
            <input type="text" name="username" required value="<?= $user['username'] ?>"><br><br>
            Password Lama:
            <input type="text" name="password_lama">

            <br><br>

            Password Baru:
            <input type="text" name="password_baru">

            <br><br>

            Konfirmasi Password Baru:
            <input type="text" name="konfirmasi_password">

            <br><br>
            <button class="beli-btn" name="update">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>