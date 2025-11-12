<?php
$hostname = "localhost";
$database = "dbbarang";
$username = "root";
$password = "";
$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}

if(isset($_POST['submit'])) {
    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $harga_brg = $_POST['harga_brg'];
    
    $sql = "INSERT INTO barang (code_brg, nama_brg, harga_brg) VALUES ('$kode_brg', '$nama_brg', '$harga_brg')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "Data berhasil disimpan!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
    
    mysqli_close($koneksi);
    header("Location: barang.php");
    exit();
}
?>


