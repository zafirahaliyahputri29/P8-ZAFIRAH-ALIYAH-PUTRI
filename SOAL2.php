<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Pecahan Uang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 50px;
        }
        .container {
            background-color: #fff;
            width: 450px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        .btn {
            margin-top: 15px;
            width: 48%;
            padding: 8px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .submit {
            background-color: #4CAF50;
            color: white;
        }
        .reset {
            background-color: #f44336;
            color: white;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            text-align: center;
            padding: 8px;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .result {
            margin-top: 20px;
            background-color: #e8f5e9;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hitung Pecahan Uang</h2>
    <form method="post" action="">
        <label for="jumlah_uang">Masukkan Jumlah Uang (Rp):</label>
        <input type="number" name="jumlah_uang" id="jumlah_uang" placeholder="Contoh: 1575250" required>

        <input type="submit" name="proses" value="Hitung Pecahan" class="btn submit">
        <input type="reset" value="Reset" class="btn reset">
    </form>

    <?php
    if (isset($_POST['proses'])) {
        $jumlah_uang = $_POST['jumlah_uang'];
        $sisa = $jumlah_uang;

        // Daftar pecahan yang tersedia
        $pecahan = [100000, 50000, 20000, 5000, 100, 50];
        $hasil = [];

        foreach ($pecahan as $nilai) {
            $hasil[$nilai] = intdiv($sisa, $nilai);
            $sisa = $sisa % $nilai;
        }

        echo "<div class='result'>";
        echo "Jumlah uang: Rp " . number_format($jumlah_uang, 0, ',', '.') . "<br>";
        echo "</div>";

        echo "<table>";
        echo "<tr><th>Pecahan Uang</th><th>Jumlah Lembar/Keping</th></tr>";
        foreach ($hasil as $nilai => $jumlah) {
            echo "<tr><td>Rp " . number_format($nilai, 0, ',', '.') . "</td><td>$jumlah</td></tr>";
        }
        echo "</table>";

        if ($sisa > 0) {
            echo "<p><strong>Sisa yang tidak dapat ditukar: Rp " . number_format($sisa, 0, ',', '.') . "</strong></p>";
        }
    }
    ?>
</div>

</body>
</html>