<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

$id = $_GET['id_user'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM users WHERE id_user='$id'"
);

if ($query) {
    echo "<script>
            alert('Data berhasil dihapus');
            window.location='users.php';
        </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus');
            window.location='users.php';
        </script>";
}
