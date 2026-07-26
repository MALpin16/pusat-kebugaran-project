<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

$id = $_GET['id_member'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM members WHERE id_member='$id'"
);

if ($query) {
    echo "<script>
            alert('Data berhasil dihapus');
            window.location='members.php';
        </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus');
            window.location='members.php';
        </script>";
}
