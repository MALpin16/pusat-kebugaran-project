<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

$query = mysqli_query($koneksi, "
 SELECT * FROM users
");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/admin.css">
    <title>Members</title>
</head>

<body>

    <div class="container">
        <h2>Data User</h2>

        <div class="table-container">
            <table class="member-table">

                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Edit</th>
                </tr>
                <a href="tambah-user.php">Tambah</a>

                <?php
                $no = 1;

                while ($user = mysqli_fetch_assoc($query)) :
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $user['username']; ?></td>
                        <td><?= $user['role']; ?></td>
                        <td>
                            <a href="edit-user.php?id_user=<?= $user['id_user'] ?>">Edit</a>
                            <a href="hapus-user.php?id_user=<?= $user['id_user'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    <?php endwhile; ?>

            </table>
        </div>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>