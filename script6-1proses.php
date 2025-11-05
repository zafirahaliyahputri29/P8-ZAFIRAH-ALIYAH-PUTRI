<html>
<head>
    <title>Hasil Pembacaan Data Form</title>
</head>
<body>
<h1>Data yang Anda Masukkan</h1>

<?php
// ambil data dari form
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$sex    = $_POST['sex'];
$job    = $_POST['job'];
$status = isset($_POST['status']) ? $_POST['status'] : "Belum Menikah";

// tampilkan hasil
echo "Nama Anda: <b>$nama</b><br>";
echo "Alamat: <b>$alamat</b><br>";
echo "Jenis Kelamin: <b>$sex</b><br>";
echo "Pekerjaan: <b>$job</b><br>";
echo "Status Menikah: <b>$status</b><br>";
?>

</body>
</html>