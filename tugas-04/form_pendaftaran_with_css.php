
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasantri</title>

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
            max-width: 650px;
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
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input[type="text"], select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        .option {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .option label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: normal;
            margin: 0;
        }

        textarea {
            resize: vertical;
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
            padding: 20px;
            background: #eff6ff;
            border-radius: 10px;
            line-height: 2;
        }

        .result h2 {
            margin-top: 0;
            color: #1d4ed8;
            font-size: 20px;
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

    <h1>Pendaftaran Mahasantri</h1>
    <p class="subtitle">Silakan lengkapi data pendaftaran Anda.</p>

    <form method="get">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" placeholder="Masukkan NIM" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="option">
                <label>
                    <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin" value="Perempuan">
                    Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <select name="program_studi" required>
                <option value="">Pilih Program Studi</option>
                <option value="Software Development">Software Development</option>
                <option value="Digital Marketing">Digital Marketing</option>
            </select>
        </div>

        <div class="form-group">
            <label>Hobi</label>
            <div class="option">
                <label><input type="checkbox" name="hobi[]" value="Coding"> Coding</label>
                <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
                <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
                <label><input type="checkbox" name="hobi[]" value="Gaming"> Gaming</label>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="4" placeholder="Masukkan alamat lengkap" required></textarea>
        </div>

        <button type="submit" name="daftar">Daftar Sekarang</button>

    </form>

    <?php
    if (isset($_GET['daftar'])) {

        $nama = htmlspecialchars($_GET['nama']);
        $nim = htmlspecialchars($_GET['nim']);
        $jk = htmlspecialchars($_GET['jenis_kelamin']);
        $prodi = htmlspecialchars($_GET['program_studi']);
        $alamat = htmlspecialchars($_GET['alamat']);

        $hobi = isset($_GET['hobi']) ? $_GET['hobi'] : [];

        $hobi = array_map('htmlspecialchars', $hobi);

        echo "<div class='result'>";
        echo "<h2>Data Pendaftaran</h2>";
        echo "Nama : $nama <br>";
        echo "NIM : $nim <br>";
        echo "Jenis Kelamin : $jk <br>";
        echo "Program Studi : $prodi <br>";
        echo "Hobi : " . implode(", ", $hobi) . "<br>";
        echo "Alamat : $alamat";
        echo "</div>";
    }
    ?>

</div>

</body>
</html>
