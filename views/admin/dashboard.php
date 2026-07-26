<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';

$totalMember = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM members");
$totalMember = mysqli_fetch_assoc($totalMember);

$memberAktif = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
    FROM members
    WHERE status_membership = 'Aktif'"
);

$memberAktif = mysqli_fetch_assoc($memberAktif);

$memberExpired = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
    FROM members
    WHERE status_membership = 'Expired'"
);

$memberExpired = mysqli_fetch_assoc($memberExpired);

$totalPaket = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
    FROM membership_packages"
);

$totalPaket = mysqli_fetch_assoc($totalPaket);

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
    <title>Dashboard</title>
</head>

<body>
    <div class="container">
        <p>Total Member: <?= $totalMember['total'] ?></p>
        <p>Member Aktif: <?= $memberAktif['total'] ?></p>
        <p>Member Expired: <?= $memberExpired['total'] ?></p>
        <p>Total Paket Membership: <?= $totalPaket['total'] ?></p>
    </div>
    <div class="container">
        <h2>Data Member</h2>
        <div class="table-container">
            <table class="member-table">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                    <th>Paket</th>
                    <th>Status</th>
                    <th>Berlaku Sampai</th>
                </tr>
                <?php
                $no = 1;
                while ($member = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $member['nama']; ?></td>
                        <td><?= $member['jenis_kelamin']; ?></td>
                        <td><?= $member['no_hp']; ?></td>
                        <td><?= $member['nama_paket']; ?></td>
                        <td><?= $member['status_membership']; ?></td>
                        <td><?= $member['tanggal_berakhir']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <script src="/uas-pemrograman-web/assets/js/app.js"></script>
        <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>