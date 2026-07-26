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
<h2>Selamat datang, di Profil</h2>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Client</title>
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/style.css">
    <link rel="stylesheet" href="/uas-pemrograman-web/assets/css/client.css">
</head>

<body>

    <script src="/uas-pemrograman-web/assets/js/app.js"></script>
    <script src="/uas-pemrograman-web/assets/js/client.js"></script>
</body>

</html>