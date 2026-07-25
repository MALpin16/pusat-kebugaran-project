<?php
session_start();
session_destroy();
header("Location: /uas-pemrograman-web/login.php");
?>

middleware.php
<?php
session_start();

require_once 'middleware/middleware.php';
?>