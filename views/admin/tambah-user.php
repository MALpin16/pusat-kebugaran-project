<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM users WHERE username='$username'"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Username sudah digunakan');
            window.history.back();
        </script>";
        exit;
    }

    $query = "INSERT INTO users (username, password, role) VALUES ('$username','$password_hash','$role')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('User berhasil ditambahkan');
            window.location='users.php';
        </script>";
    } else {
        echo "<script>
            alert('User gagal ditambahkan');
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
    <title>Tambah user</title>
</head>

<body>

    <div class="container-form">

        <form method="POST" class="card-form">

            <h2>Tambah User</h2>

            <label>
                Username
            </label>
            <input type="text" name="username" required><br>


            <label>
                Password
            </label>
            <input type="password" name="password" required><br>


            <label>
                Role
            </label>
            <select name="role">
                <option value="admin">Admin</option>
                <option value="client">Client</option>
            </select><br>


            <button class="tambah-btn" type="submit" name="submit">
                Simpan
            </button>

        </form>

    </div>


    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>

</body>

</html>