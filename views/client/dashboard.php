<?php
require_once __DIR__ . '/../../middleware/middleware.php';
require __DIR__ . '/../layouts/sidebar.php';

?>
<h2>Selamat datang, <?= $_SESSION['username']; ?></h2>