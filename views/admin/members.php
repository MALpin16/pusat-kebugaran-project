<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

$query = mysqli_query($koneksi, "
    SELECT
        members.*,
        membership_packages.nama_paket
    FROM members
    JOIN membership_packages
        ON members.id_paket = membership_packages.id_paket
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
        <h2>Data Member</h2>

        <div class="table-container">
            <table class="member-table">

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Tanggal Daftar</th>
                    <th>Paket</th>
                    <th>Status</th>
                    <th>Berlaku Sampai</th>
                    <th>Edit</th>
                </tr>
                <a href="tambah-member.php">Tambah</a>


                <?php
                $no = 1;

                while ($member = mysqli_fetch_assoc($query)) :
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $member['nama']; ?></td>
                        <td><?= $member['jenis_kelamin']; ?></td>
                        <td><?= $member['tanggal_lahir']; ?></td>
                        <td><?= $member['no_hp']; ?></td>
                        <td><?= $member['alamat']; ?></td>
                        <td><?= $member['tanggal_daftar']; ?></td>
                        <td><?= $member['nama_paket']; ?></td>
                        <td><?= $member['status_membership']; ?></td>
                        <td><?= $member['tanggal_berakhir']; ?></td>
                        <td>
                            <a href="edit-member.php?id_member=<?= $member['id_member'] ?>">Edit</a>
                            <a href="hapus-member.php?id_member=<?= $member['id_member'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </table>
        </div>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>