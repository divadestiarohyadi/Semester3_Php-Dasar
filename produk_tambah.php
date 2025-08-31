<h3>Tambah Produk</h3>
<form action="" method="POST">
    <table>
        <tr>
            <td width="150px">Kode Produk</td>
            <td> <input type="'text" name="kode" size="8"></td>
        </tr>
        <tr>
            <td>Nama Produk</td>
            <td> <input type="text" name="nama" size="30"></td>
        </tr>
        <tr>
            <td>Harga</td>
            <td> <input type="text" name="harga" size="15"></td>
        </tr>
        <tr>
            <td></td>
            <td> <input type="submit" name="save" value="simpan"></td>
        </tr>
    </table>
</form>

<?php

include "koneksi.php";

if(isset($_POST['save'])){
    mysqli_query($koneksi, "INSERT INTO produk SET

    kode_produk = '$_POST[kode]',
    nama_produk = '$_POST[nama]',
    harga = '$_POST[harga]'");

echo "Data berhasil ditambah";
}

?>