
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Mahasantri</title>
</head>
<body>

    <h1>Form Penilaian Mahasantri</h1>

    <form method="post">

        Username : <br>
        <input type="text" name="username" required>
        <br><br>

        Password : <br>
        <input type="password" name="password" required>
        <br><br>

        Mata Kuliah : <br>
        <select name="mata_kuliah" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <option value="Pemrograman Web">Pemrograman Web</option>
            <option value="Basis Data">Basis Data</option>
            <option value="Struktur Data">Struktur Data</option>
            <option value="UI/UX Design">UI/UX Design</option>
            <option value="Jaringan Komputer">Jaringan Komputer</option>
        </select>
        <br><br>

        Nilai : <br>
        <input type="number" name="nilai" min="0" max="100" required>
        <br><br>

        <button type="submit" name="proses">Proses</button>

    </form>

    
<?php

if (isset($_POST['proses'])) {

    $username = htmlspecialchars($_POST['username']);
    $mata_kuliah = htmlspecialchars($_POST['mata_kuliah']);
    $nilai = (int) $_POST['nilai'];

    // Menentukan predikat
    if ($nilai >= 85) {
        $predikat = "A";
        $keterangan = "Sangat Baik";
    } elseif ($nilai >= 75) {
        $predikat = "B";
        $keterangan = "Baik";
    } elseif ($nilai >= 65) {
        $predikat = "C";
        $keterangan = "Cukup";
    } elseif ($nilai >= 50) {
        $predikat = "D";
        $keterangan = "Kurang";
    } else {
        $predikat = "E";
        $keterangan = "Sangat Kurang";
    }

    // Menentukan status kelulusan
    if ($nilai >= 75) {
        $status = "Lulus";
    } else {
        $status = "Tidak Lulus";
    }

    echo "<h2>Hasil Penilaian</h2>";

    echo "Username : $username <br>";
    echo "Mata Kuliah : $mata_kuliah <br>";
    echo "Nilai : $nilai <br>";
    echo "Status : $status <br>";
    echo "Predikat : $predikat <br>";
    echo "Keterangan : $keterangan";

}

?>

</body>
</html>
