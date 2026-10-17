<?php

include "koneksi.php";

$id_teknisi = $_GET["id"];

$sql = "DELETE FROM teknisi
        WHERE id_teknisi = '$id_teknisi'";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Data gagal dihapus: " . mysqli_error($koneksi);
}

?>