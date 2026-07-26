<?php
require_once __DIR__ . '/../../config/koneksi.php';
// Konfirmasi login
require_once __DIR__ . '/../../middleware/middleware.php';
// Konfirmasi admin
require_once __DIR__ . '/../../middleware/admin.php';

require __DIR__ . '/../layouts/sidebar.php';



$dataPerHalaman = 5;

$halamanAktif = isset($_GET['page']) ? $_GET['page'] : 1;
$keyword = isset($_GET['keyword'])
    ? $_GET['keyword']
    : '';

$offset = ($halamanAktif - 1) * $dataPerHalaman;

$count = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM members WHERE nama LIKE '%$keyword%'"
);

$totalData = mysqli_fetch_assoc($count)['total'];

$totalHalaman = ceil($totalData / $dataPerHalaman);
$query_data = mysqli_query(
    $koneksi,
    "
    SELECT
        members.*,
        membership_packages.nama_paket
    FROM members
    JOIN membership_packages
        ON members.id_paket = membership_packages.id_paket
    WHERE members.nama LIKE '%$keyword%'
    LIMIT $dataPerHalaman
    OFFSET $offset
    "
);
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
        <div class="header-hero">

            <h2>Data Member</h2>
            <form method="GET">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari data..."
                    value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">

                <button type="submit">
                    Cari
                </button>

            </form>
        </div>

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

                <?php if (mysqli_num_rows($query_data) > 0): ?>
                    <?php
                    $no = $offset + 1;

                    while ($member = mysqli_fetch_assoc($query_data)) :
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
                                <a href="edit-member.php?id_member=<?= $member['id_member'] ?>" class="tambah-btn">Edit</a>
                                <a href="hapus-member.php?id_member=<?= $member['id_member'] ?>" class="hapus-btn" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">
                            Data tidak ditemukan
                        </td>
                    </tr>

                <?php endif; ?>

            </table>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                    <a href="?page=<?= $i; ?>&keyword=<?= $keyword; ?>"
                        class="<?= ($i == $halamanAktif) ? 'active' : ''; ?>">
                        <?= $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/admin.js"></script>
</body>

</html>