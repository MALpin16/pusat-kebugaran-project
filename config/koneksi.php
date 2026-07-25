<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_pusat_kebugaran"
);

if(!$koneksi){
    die("Koneksi gagal");
}
?>