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
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE code_brg='$kode'");
$data = mysqli_fetch_array($query);

if(isset($_POST['update'])) {
    $nama_brg = $_POST['nama_brg'];
    $harga_brg = $_POST['harga_brg'];
    
    $sql = "UPDATE barang SET nama_brg='$nama_brg', harga_brg='$harga_brg' WHERE code_brg='$kode'";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "Data berhasil diupdate!";
        header("Location: barang.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Barang</title>
</head>
<body>
    <form method="post" action="">
        <table width="404" border="1" align="center" cellpadding="5" cellspacing="0">
            <tr>
                <td colspan="2" align="center" bgcolor="#CCFF66">EDIT DATA BARANG</td>
            </tr>
            <tr>
                <td width="144">Kode Barang</td>
                <td width="240"><?php echo $data['code_brg']; ?></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><textarea name="nama_brg" wrap="soft" cols="50"><?php echo $data['nama_brg']; ?></textarea></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="text" name="harga_brg" value="<?php echo $data['harga_brg']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="update" value="Update">
                    <a href="barang.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
<?php mysqli_close($koneksi);?>

