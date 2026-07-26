<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

$query = mysqli_query($koneksi, "
 SELECT * FROM membership_packages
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
        <h2>Data Membership</h2>

        <div class="table-container">
            <table class="member-table">

                <tr>
                    <th>No</th>
                    <th>Nama Paket</th>
                    <th>Durasi Hari</th>
                    <th>Harga</th>
                    <th>Edit</th>
                </tr>
                <a href="tambah-membership.php">Tambah</a>


                <?php
                $no = 1;

                while ($membership = mysqli_fetch_assoc($query)) :
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $membership['nama_paket']; ?></td>
                        <td><?= $membership['durasi_hari']; ?></td>
                        <td>Rp.<?= $membership['harga']; ?></td>
                        <td>
                            <a href="edit-membership.php?id_paket=<?= $membership['id_paket'] ?>">Edit</a>
                            <a href="hapus-membership.php?id_paket=<?= $membership['id_paket'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </table>
        </div>
    </div>
    require __DIR__ . '/../layouts/sidebar.php';

    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>