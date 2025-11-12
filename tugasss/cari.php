<!DOCTYPE html>
<html>
<head>
    <title>Cari Data Barang</title>
</head>
<body>
<?php
$hostname = "localhost";
$database = "dbbarang";
$username = "root";
$password = "";
$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}
?>

<form method="get" action="">
    <table width="500" border="0" align="center" cellpadding="5">
        <tr>
            <td>Cari Nama Barang:</td>
            <td><input type="text" name="cari" value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>"></td>
            <td><input type="submit" value="Cari"></td>
        </tr>
    </table>
</form>

<?php
if(isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE nama_brg LIKE '%$cari%'");
?>
<table width="500" border="1" align="center" cellpadding="3" cellspacing="0">
    <tr>
        <td colspan="3" align="center" bgcolor="#CCFF66">HASIL PENCARIAN</td>
    </tr>
    <tr>
        <td width="70" align="center" bgcolor="#F0F0F0">Kode Barang</td>
        <td width="200" align="center" bgcolor="#F0F0F0">Nama Barang</td>
        <td width="100" align="center" bgcolor="#F0F0F0">Harga Barang</td>
    </tr>
    <?php
    if(mysqli_num_rows($query) > 0) {
        while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
        <td align="center"><?php echo $data['code_brg']; ?></td>
        <td><?php echo $data['nama_brg']; ?></td>
        <td align="right">Rp. <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
    </tr>
    <?php 
        }
    } else {
        echo "<tr><td colspan='3' align='center'>Data tidak ditemukan</td></tr>";
    }
    ?>
</table>
<?php } ?>
<br>
<center><a href="barang.php">Kembali ke Data Barang</a></center>
</body>
</html>
<?php mysqli_close($koneksi);?>


