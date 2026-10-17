<?php

include "koneksi.php";

$sql = "SELECT * FROM teknisi";
$result = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>IT Support & Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>IT Support & Helpdesk</h2>
    </header>


    <main>

        <section class="judul-halaman">

            <h1>Modul Teknisi / Support Staff</h1>

            <p>
                Pengelolaan Data Teknisi IT
            </p>

        </section>

        <section class="card">

            <h2>Form Data Teknisi</h2>

            <form
                method="POST"
                action="proses-tambah.php">

                <label>Nama Teknisi:</label>
                <br>

                <input
                    type="text"
                    name="nama_teknisi"
                    required>

                <br><br>


                <label>Keahlian:</label>
                <br>

                <select
                    name="keahlian"
                    required>

                    <option value="">
                        -- Pilih Keahlian --
                    </option>

                    <option value="Network">
                        Network
                    </option>

                    <option value="DB">
                        DB
                    </option>

                    <option value="Hardware">
                        Hardware
                    </option>

                </select>

                <br><br>


                <label>Kontak Internal:</label>
                <br>

                <input
                    type="text"
                    name="kontak_internal"
                    required>

                <br><br>


                <button type="submit">
                    Simpan Teknisi
                </button>

            </form>

        </section>


        <section class="table-card">

            <div class="table-header">

                <h2>Daftar Teknisi</h2>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>No</th>

                        <th>
                            Nama Teknisi
                        </th>

                        <th>
                            Keahlian
                        </th>

                        <th>
                            Kontak Internal
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $no = 1;

                    if (mysqli_num_rows($result) > 0) {

                        while ($data = mysqli_fetch_assoc($result)) {

                    ?>

                            <tr>

                                <td>
                                    <?php echo $no++; ?>
                                </td>


                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $data["nama_teknisi"]
                                    );
                                    ?>
                                </td>


                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $data["keahlian"]
                                    );
                                    ?>
                                </td>


                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $data["kontak_internal"]
                                    );
                                    ?>
                                </td>


                                <td>

                                    <a
                                        class="edit"
                                        href="edit.php?id=<?php echo $data["id_teknisi"]; ?>">
                                        Edit
                                    </a>


                                    <a
                                        class="hapus"
                                        href="hapus.php?id=<?php echo $data["id_teknisi"]; ?>"
                                        onclick="return confirm('Yakin ingin menghapus data teknisi ini?');">
                                        Hapus
                                    </a>

                                </td>

                            </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td
                                colspan="5"
                                class="data-kosong">

                                Belum ada data teknisi.

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                </tbody>

            </table>

        </section>

    </main>

</body>

</html>