<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi client
require_once __DIR__ . '/../../middleware/client.php';

require __DIR__ . '/../layouts/sidebar.php';
require __DIR__ . '/../../helpers/member.php';

$id = $_SESSION['id'];

$member = cekMember($koneksi, $id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
    <title>Dashboard Client</title>
</head>

<body>
    <div class="container">
        <div class="dashboard">
            <h1>Selamat Datang, <?= $_SESSION['username']; ?></h1>
            <p>Pantau informasi membership Anda melalui dashboard ini.</p>

            <div class="card-container">
                <div class="dashboard-card">
                    <h3>Paket Membership</h3>
                    <p><?= $member['nama_paket']; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>Status</h3>
                    <p class="<?= strtolower($member['status_membership']); ?>">
                        <?= $member['status_membership']; ?>
                    </p>
                </div>
                <div class="dashboard-card">
                    <h3>Berlaku Sampai</h3>
                    <p><?= $member['tanggal_berakhir']; ?></p>
                </div>
            </div>
            <div class="profile-card">
                <h2>Profil Saya</h2>
                <div class="profile-info">
                    <div>

                        <?php if (!empty($member['profil'])): ?>
                            <img src="/uas-pemrograman-web/assets/img/<?= !empty($member['profil']) ? $member['profil'] : 'user.png'; ?>" class="profil-member" alt="Foto Profil">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                    <div class="hero-bio">

                        <p>
                            Nama:
                            <b><?= $member['nama']; ?></b>
                        </p>
                        <p>
                            Nomor HP:
                            <b><?= $member['no_hp']; ?></b>
                        </p>
                        <p>
                            Alamat:
                            <b><?= $member['alamat']; ?></b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>