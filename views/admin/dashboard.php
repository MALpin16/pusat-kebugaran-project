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
        <h2>Statistik</h2>
        <div class="chart-container">
            <canvas id="memberChart"></canvas>
        </div>
        <script src="/uas-pemrograman-web/assets/js/app.js"></script>
        <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('memberChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [
                        'Total Member',
                        'Member Aktif',
                        'Member Expired',
                        'Total Paket'
                    ],
                    datasets: [{
                        label: 'Jumlah',
                        data: [
                            <?= $totalMember['total'] ?>,
                            <?= $memberAktif['total'] ?>,
                            <?= $memberExpired['total'] ?>,
                            <?= $totalPaket['total'] ?>
                        ],
                        backgroundColor: [
                            '#1b4ef5',
                            '#22c55e',
                            '#ef4444',
                            '#f59e0b'
                        ],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        </script>
</body>

</html>