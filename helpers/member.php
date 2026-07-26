<?php
function cekMember($koneksi, $id_user)
{
    $query = mysqli_query(
        $koneksi,
        "SELECT
        members.*,
        membership_packages.nama_paket
    FROM members
    JOIN membership_packages
        ON members.id_paket = membership_packages.id_paket 
    WHERE members.id_user='$id_user'"
    );

    $member = mysqli_fetch_assoc($query);

    if ($member == null) {
        header("Location: /uas-pemrograman-web/views/client/index.php");
        exit;
    }
    return $member;
}
