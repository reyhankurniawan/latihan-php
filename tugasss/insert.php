<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data Barang</title>
</head>
<body>
    <form method="post" action="process_simpan.php">
        <table width="404" border="1" align="center" cellpadding="5" cellspacing="0">
            <tr>
                <td colspan="2" align="center" bgcolor="#CCFF66">DATA BARANG</td>
            </tr>
            <tr>
                <td width="144">Kode Barang</td>
                <td width="240"><input name="kode_brg" type="text" id="kode_brg"></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><textarea name="nama_brg" wrap="soft" id="nama_brg" cols="50"></textarea></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="text" name="harga_brg" id="harga_brg"></td>
            </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" name="submit" id="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
    <center><a href="barang.php">+ View Barang</a></center>
</body>
</html>
