
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasantri</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 40px 16px;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        h1 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .result {
            margin-top: 30px;
            padding: 22px;
            background: #eff6ff;
            border-radius: 10px;
            line-height: 2;
        }

        .result h2 {
            margin-top: 0;
            color: #1d4ed8;
            font-size: 20px;
        }

        .status {
            font-weight: bold;
            color: #15803d;
        }

        .failed {
            color: #dc2626;
        }

        @media (max-width: 480px) {
            .container {
                padding: 23px 18px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Form Penilaian Mahasantri</h1>
    <p class="subtitle">Silakan masukkan data untuk memproses penilaian.</p>

    <form method="post">

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <div class="form-group">
            <label>Mata Kuliah</label>
            <select name="mata_kuliah" required>
                <option value="">Pilih Mata Kuliah</option>
                <option value="Pemrograman Web">Pemrograman Web</option>
                <option value="Basis Data">Basis Data</option>
                <option value="Struktur Data">Struktur Data</option>
                <option value="UI/UX Design">UI/UX Design</option>
                <option value="Jaringan Komputer">Jaringan Komputer</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai (0 - 100)</label>
            <input type="number" name="nilai" min="0" max="100" placeholder="Masukkan nilai" required>
        </div>

        <button type="submit" name="proses">Proses Penilaian</button>

    </form>

    <?php

    if (isset($_POST['proses'])) {

        $username = htmlspecialchars($_POST['username']);
        $mata_kuliah = htmlspecialchars($_POST['mata_kuliah']);
        $nilai = (int) $_POST['nilai'];

        if ($nilai < 0 || $nilai > 100) {
            echo "<p>Nilai harus berada antara 0 sampai 100.</p>";
        } else {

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

            $status = ($nilai >= 75) ? "Lulus" : "Tidak Lulus";

            $warna = ($nilai >= 75) ? "status" : "status failed";

            echo "<div class='result'>";
            echo "<h2>Hasil Penilaian</h2>";
            echo "Username : $username <br>";
            echo "Mata Kuliah : $mata_kuliah <br>";
            echo "Nilai : $nilai <br>";
            echo "Status : <span class='$warna'>$status</span><br>";
            echo "Predikat : $predikat <br>";
            echo "Keterangan : $keterangan";
            echo "</div>";
        }
    }

    ?>

</div>

</body>
</html>
