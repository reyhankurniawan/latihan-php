<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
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

<table width="500" border="1" align="center" cellpadding="3" cellspacing="0">
    <tr>
        <td colspan="4" align="center" bgcolor="#CCFF66">DATA BARANG</td>
    </tr>
    <tr>
        <td width="70" align="center" bgcolor="#F0F0F0">Kode Barang</td>
        <td width="200" align="center" bgcolor="#F0F0F0">Nama Barang</td>
        <td width="100" align="center" bgcolor="#F0F0F0">Harga Barang</td>
        <td width="130" align="center" bgcolor="#F0F0F0">Aksi</td>
    </tr>
    <?php
    $no = 1;
    $query = mysqli_query($koneksi, "SELECT * FROM barang");
    while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
        <td align="center"><?php echo $data['code_brg']; ?></td>
        <td><?php echo $data['nama_brg']; ?></td>
        <td align="right">Rp. <?php echo number_format($data['harga_brg'], 0, ',', '.'); ?></td>
        <td align="center">
            <a href="edit.php?kode=<?php echo $data['code_brg']; ?>">Edit</a> | 
            <a href="delete.php?kode=<?php echo $data['code_brg']; ?>" onclick="return confirm('Yakin hapus data?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
<br>
<center>
    <a href="insert.php">+ Add Barang</a> | 
    <a href="cari.php">Cari Barang</a>
</center>
</body>
</html>
<?php mysqli_close($koneksi); ?>
