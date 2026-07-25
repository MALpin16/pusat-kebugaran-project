<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/admin.css">
    <title>Members</title>
</head>

<body>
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

    <div class="container">
        <h2>Data Membership</h2>

        <div class="table-container">
            <table class="member-table">

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Durasi Hari</th>
                    <th>Harga</th>
                </tr>

                <?php
                $no = 1;

                while ($member = mysqli_fetch_assoc($query)) :
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $member['nama_paket']; ?></td>
                        <td><?= $member['durasi_hari']; ?></td>
                        <td><?= $member['harga']; ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>
        </div>
    </div>

</body>

</html>