<!DOCTYPE html>
<html>

<head>
    <title>Tambah Teknisi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <h2>IT Support & Helpdesk</h2>
    </header>

    <main>

        <section class="judul-halaman">
            <h1>Tambah Data Teknisi</h1>
            <p>Modul Teknisi / Support Staff</p>
        </section>

        <section class="card">

            <h2>Form Data Teknisi</h2>

            @if (session('success'))
                <p>{{ session('success') }}</p>
            @endif

            <form
                action="{{ route('teknisi.store') }}"
                method="POST">

                @csrf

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

    </main>

</body>

</html>