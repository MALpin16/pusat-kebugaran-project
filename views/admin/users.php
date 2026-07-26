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
    "SELECT COUNT(*) AS total FROM users WHERE username LIKE '%$keyword%'"
);

$totalData = mysqli_fetch_assoc($count)['total'];

$totalHalaman = ceil($totalData / $dataPerHalaman);

$query = mysqli_query(
    $koneksi,
    "
    SELECT * FROM users
    WHERE username LIKE '%$keyword%'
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
            <h2>Data User</h2>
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

        <a href="tambah-user.php" class="tambah-btn">Tambah</a>
        <div class="table-container">
            <table class="member-table">

                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Edit</th>
                </tr>

                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php
                    $no = $offset + 1;

                    while ($user = mysqli_fetch_assoc($query)) :
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $user['username']; ?></td>
                            <td><?= $user['role']; ?></td>
                            <td>
                                <a href="edit-user.php?id_user=<?= $user['id_user'] ?>" class="tambah-btn">Edit</a>
                                <a href="hapus-user.php?id_user=<?= $user['id_user'] ?>" class="hapus-btn" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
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