<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi client
require_once __DIR__ . '/../../middleware/client.php';

$id = $_SESSION['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT *
    FROM members
    JOIN membership_packages
        ON members.id_paket = membership_packages.id_paket 
    WHERE members.id_user='$id'"
);

$query_paket = mysqli_query(
    $koneksi,
    "SELECT *
    FROM membership_packages"
);

$member = mysqli_fetch_assoc($query);
$paket = mysqli_fetch_assoc($query_paket);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
    <title>Pusat Kebugaran Badung</title>
</head>

<body>
    <div class="container">

        <nav class="navbar">
            <h2 class="logo">Pusat Kebugaran Badung</h2>

            <ul>
                <?php if (!isset($member['id_member'])): ?>
                    <li><a href="#">Home</a></li>
                    <li><a href="#paket">Paket</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="/uas-pemrograman-web/logout.php">Logout</a></li>
                <?php elseif (isset($member['id_member'])): ?>
                    <li><a href="#">Home</a></li>
                    <li><a href="#paket">Paket</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="/uas-pemrograman-web/views/client/dashboard.php">Dashboard</a></li>
                <?php endif; ?>
            </ul>
        </nav>


        <section class="hero">

            <div class="hero-text">
                <h1>
                    Bangun Tubuh Sehat,
                    Mulai Hidup Lebih Baik
                </h1>

                <p>
                    Pusat kebugaran modern yang ada di Badung dengan fasilitas lengkap
                    untuk membantu kamu mencapai target fitness.
                </p>

                <a href="#paket" class="btn btn-paket">
                    Lihat Paket
                </a>
            </div>

        </section>


        <section class="about" id="about">

            <h2>
                Kenapa Memilih Kami?
            </h2>

            <div class="features">

                <div class="feature-card">
                    <h3>Alat Modern</h3>
                    <p>
                        Peralatan fitness lengkap dan berkualitas.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Trainer Profesional</h3>
                    <p>
                        Dapatkan panduan latihan yang tepat.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Tempat Nyaman</h3>
                    <p>
                        Ruangan bersih dan nyaman untuk latihan.
                    </p>
                </div>

            </div>

        </section>


        <section class="paket" id="paket">

            <h2>
                Paket Membership
            </h2>

            <div class="package-list">

                <?php while ($paket = mysqli_fetch_assoc($query_paket)) { ?>

                    <div class="package-card">

                        <h3>
                            <?= $paket['nama_paket']; ?>
                        </h3>

                        <p class="price">
                            Rp <?= number_format($paket['harga']); ?>
                        </p>

                        <p class="durasi">
                            <span><?= $paket['durasi_hari']; ?></span> Hari
                        </p>

                        <button class="btn-paket">
                            <a href="tambah-membership.php?id_paket=<?= $paket['id_paket'] ?>">Pilih Paket</a>

                        </button>

                    </div>

                <?php } ?>

            </div>

        </section>

        <footer class="footer">

            <div class="footer-content">

                <div class="footer-brand">
                    <h3>Pusat Kebugaran Badung</h3>

                    <p>
                        Tempat terbaik untuk membangun tubuh sehat
                        dan menjalani hidup lebih aktif.
                    </p>
                </div>


                <div class="footer-menu">

                    <h4>Menu</h4>

                    <a href="#">Home</a>
                    <a href="#paket">Paket</a>
                    <a href="#tentang">Tentang</a>

                </div>


                <div class="footer-contact">

                    <h4>Kontak</h4>

                    <p>
                        Badung, Bali
                    </p>

                    <p>
                        +62 812-3456-7890
                    </p>

                    <p>
                        info@pusatkebugaran.com
                    </p>

                </div>

            </div>


            <div class="footer-bottom">

                <p>
                    © 2026 Pusat Kebugaran Badung. All Rights Reserved.
                </p>

            </div>

        </footer>

    </div>

    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>