<?php
$bilangan1 = $_GET['bill1'];
$bilangan2 = $_GET['bill2'];
$jumlah = $bilangan1 + $bilangan2;
?>
<html>
<head>
    <title>Contoh Request GET</title>
</head>
<body>
    <h1>Input dua bilangan</h1>
    <?php
    echo "<p>Anda telah memasukkan bilangan pertama = ".$bilangan1."</p>";
    echo "<p>Anda telah memasukkan bilangan kedua = ".$bilangan2."</p>";
    echo "<p>Hasil penjumlannya adalah ".$jumlah."</p>";
    ?>
</body>
</html>