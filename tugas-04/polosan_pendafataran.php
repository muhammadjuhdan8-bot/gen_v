
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Mahasantri GET</title>
</head>
<body>

    <h1>Form Pendaftaran Mahasantri</h1>

    <form method="get">

        Nama : <br>
        <input type="text" name="nama" required>
        <br><br>

        NIM : <br>
        <input type="text" name="nim" required>
        <br><br>

        Jenis Kelamin : <br>
        <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
        Laki-laki

        <input type="radio" name="jenis_kelamin" value="Perempuan">
        Perempuan
        <br><br>

        Program Studi : <br>
        <select name="program_studi" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="Software Development">Software Development</option>
            <option value="Digital Marketing">Digital Marketing</option>
        </select>
        <br><br>

        Hobi : <br>
        <input type="checkbox" name="hobi[]" value="Coding">
        Coding

        <input type="checkbox" name="hobi[]" value="Olahraga">
        Olahraga

        <input type="checkbox" name="hobi[]" value="Membaca">
        Membaca

        <input type="checkbox" name="hobi[]" value="Gaming">
        Gaming
        <br><br>

        Alamat : <br>
        <textarea name="alamat" rows="4" cols="30" required></textarea>
        <br><br>

        <button type="submit" name="daftar">Daftar</button>

    </form>

    <?php

    if (isset($_GET['daftar'])) {

        $nama = htmlspecialchars($_GET['nama']);
        $nim = htmlspecialchars($_GET['nim']);
        $jenis_kelamin = htmlspecialchars($_GET['jenis_kelamin']);
        $program_studi = htmlspecialchars($_GET['program_studi']);
        $alamat = htmlspecialchars($_GET['alamat']);

        $hobi = isset($_GET['hobi'])
            ? $_GET['hobi']
            : [];

        echo "<h2>Data Pendaftaran</h2>";

        echo "Nama : $nama <br>";
        echo "NIM : $nim <br>";
        echo "Jenis Kelamin : $jenis_kelamin <br>";
        echo "Program Studi : $program_studi <br>";

        echo "Hobi : " . htmlspecialchars(implode(", ", $hobi)) . "<br>";

        echo "Alamat : $alamat";

    }

    ?>

</body>
</html>
