<?php
require_once __DIR__ . '/middleware.php';

if ($_SESSION['role'] != 'client') {
    header("Location: /uas-pemrograman-web/index.php");
    exit;
}
