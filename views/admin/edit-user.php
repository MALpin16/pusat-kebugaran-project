<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

$id = $_GET['id_user'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users WHERE id_user='$id'"
);

$user = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $role = $_POST['role'];

    $update = mysqli_query($koneksi, "UPDATE users SET 
    username='$username',
    role='$role' WHERE id_user='$id'");

    if ($update) {
        echo "<script>
            alert('User berhasil diupdate');
            window.location='users.php';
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
    <title>Edit user</title>
</head>

<body>
    <div class="container-form">
        <form method="POST">
            Username:
            <input type="text" name="username" required value="<?= $user['username'] ?>"><br><br>
            Role:
            <select name="role">
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="client" <?= $user['role'] == 'client' ? 'selected' : '' ?>>Client</option>
            </select><br><br>
            <button name="update" class="tambah-btn">Simpan</button>
        </form>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>