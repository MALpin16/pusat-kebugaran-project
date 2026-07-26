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
        ON members.id_paket = membership_packages.id_paket WHERE id_member='$id'"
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
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
    <title>Pusat Kebugaran Badung</title>
</head>

<body>
    <div class="container">

        <nav class="navbar">
            <h2 class="logo">Pusat Kebugaran Badung</h2>

            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#paket">Paket</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="/uas-pemrograman-web/logout.php">Logout</a></li>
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

                <a href="#paket" class="btn">
                    Lihat Paket
                </a>
            </div>

            <div class="hero-image">
                <img src="/uas-pemrograman-web/assets/img/gym.jpg"
                    alt="Gym">
            </div>

        </section>


        <section class="about" id="about">

            <h2>
                Kenapa Memilih Kami?
            </h2>

            <div class="features">

                <div class="card">
                    <h3>Alat Modern</h3>
                    <p>
                        Peralatan fitness lengkap dan berkualitas.
                    </p>
                </div>

                <div class="card">
                    <h3>Trainer Profesional</h3>
                    <p>
                        Dapatkan panduan latihan yang tepat.
                    </p>
                </div>

                <div class="card">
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

                        <p>
                            <?= $paket['durasi_hari']; ?> Hari
                        </p>

                        <button>
                            <a href="tambah-membership.php?id_paket=<?= $paket['id_paket'] ?>">Pilih Paket</a>

                        </button>

                    </div>

                <?php } ?>

            </div>

        </section>


        <footer>
            <p>
                © 2026 Pusat Kebugaran Badung. All Rights Reserved.
            </p>
        </footer>

    </div>

    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>