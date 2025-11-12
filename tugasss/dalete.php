<?php
$hostname = "localhost";
$database = "dbbarang";
$username = "root";
$password = "";
$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}

$kode = $_GET['kode'];
$sql = "DELETE FROM barang WHERE code_brg='$kode'";

if(mysqli_query($koneksi, $sql)) {
    echo "Data berhasil dihapus!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
header("Location: barang.php");
exit();
?>
