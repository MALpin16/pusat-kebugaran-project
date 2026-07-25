<?php
session_start();

if(!isset($_SESSION['login'])) {
    header("Location: /uas-pemrograman-web/login.php");
    exit;
}
?>