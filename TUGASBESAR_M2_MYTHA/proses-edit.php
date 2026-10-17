<?php

include "koneksi.php";

$id_teknisi = $_POST["id_teknisi"];
$nama_teknisi = $_POST["nama_teknisi"];
$keahlian = $_POST["keahlian"];
$kontak_internal = $_POST["kontak_internal"];

$sql = "UPDATE teknisi
        SET nama_teknisi = '$nama_teknisi',
            keahlian = '$keahlian',
            kontak_internal = '$kontak_internal'
        WHERE id_teknisi = '$id_teknisi'";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Data gagal diubah: " . mysqli_error($koneksi);
}

?>