<?php

include "koneksi.php";

$nama_teknisi = $_POST["nama_teknisi"];
$keahlian = $_POST["keahlian"];
$kontak_internal = $_POST["kontak_internal"];

$sql = "INSERT INTO teknisi (nama_teknisi, keahlian, kontak_internal)
        VALUES ('$nama_teknisi', '$keahlian', '$kontak_internal')";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Data gagal ditambahkan: " . mysqli_error($koneksi);
}

?>