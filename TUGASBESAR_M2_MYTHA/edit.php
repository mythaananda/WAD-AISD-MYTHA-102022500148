<?php

include "koneksi.php";

$id_teknisi = $_GET["id"];

$sql = "SELECT * FROM teknisi
        WHERE id_teknisi = '$id_teknisi'";

$result = mysqli_query($koneksi, $sql);

$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Data Teknisi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>IT Support & Helpdesk</h2>
    </header>


    <main>

        <section class="judul-halaman">

            <h1>Edit Data Teknisi</h1>

            <p>Modul Teknisi / Support Staff</p>

        </section>


        <section class="card">

            <h2>Form Edit Teknisi</h2>


            <form method="POST" action="proses-edit.php">

                <input
                    type="hidden"
                    name="id_teknisi"
                    value="<?php echo $data["id_teknisi"]; ?>">


                <label>Nama Teknisi:</label>
                <br>

                <input
                    type="text"
                    name="nama_teknisi"
                    value="<?php echo $data["nama_teknisi"]; ?>"
                    required>


                <br><br>


                <label>Keahlian:</label>
                <br>

                <select name="keahlian" required>

                    <option value="Network"
                        <?php if ($data["keahlian"] == "Network") echo "selected"; ?>>
                        Network
                    </option>

                    <option value="DB"
                        <?php if ($data["keahlian"] == "DB") echo "selected"; ?>>
                        DB
                    </option>

                    <option value="Hardware"
                        <?php if ($data["keahlian"] == "Hardware") echo "selected"; ?>>
                        Hardware
                    </option>

                </select>


                <br><br>


                <label>Kontak Internal:</label>
                <br>

                <input
                    type="text"
                    name="kontak_internal"
                    value="<?php echo $data["kontak_internal"]; ?>"
                    required>


                <br><br>


                <button type="submit">
                    Simpan Perubahan
                </button>

            </form>

        </section>

    </main>

</body>

</html>