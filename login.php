<?php
session_start();

require_once __DIR__ . '/config/koneksi.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            echo "<script>
            alert('Password salah.');
        </script>";
        }
    } else {
        echo "<script>
            alert('Pengguna tidak ditemukan.');
        </script>";
    }
}
?>
<div class="container-login">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <h2 class="login-label">Login</h2>
    <form method="POST" class="login-form">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit" name="login">Login</button>
    </form>
</div>

<?php if (isset($error)) echo $error; ?>