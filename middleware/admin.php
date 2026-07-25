<?php
require_once __DIR__ . '/middleware.php';

if($_SESSION['role'] != 'admin') {
    header("Location: /uas-pemrograman-web/index.php");
    exit;
}
?>