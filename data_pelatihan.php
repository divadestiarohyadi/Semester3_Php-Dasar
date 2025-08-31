<?php 
    require 'function.php';    
    include 'sidebar.php';
    $peserta = query("SELECT * FROM tbl_peserta");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelatihan</title>
    <link rel="stylesheet" href="data_pelatihan_style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <div class="data-pelatihan">
            <div class="header">
                <h2>Data Pelatihan</h2>
            </div>
                <div class="box">
                    <div class="content">
                        <label for="search">Cari Data : </label>
                        <input type="text" name="search" id="search" placeholder="Ketik disini..." autofocus>
                        <br><br>
                        <table border="0" cellpadding="10" cellspacing="0" width="100%">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kejuruan</th>
                                <th>Instruktur</th>
                                <th>Ruang</th>
                                <th>Jadwal</th>
                                <th>Opsi</th>
                            </tr>
                            <?php $i = 1; ?>
                            <?php foreach($peserta as $row) : ?>
                                <!-- foreach($peserta as $row) :  -->
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row["nama"]; ?></td>
                                <td><?= $row["kejuruan"]; ?></td>
                                <td><?= $row["tempat_lahir"]; ?></td>
                                <td><?= $row["tanggal_lahir"]; ?></td>
                                <td><?= $row["jenis_kelamin"]; ?></td>
                                <td>
                                    <button type="submit" name="submit" id="ubah">ubah</button>
                                    <button type="submit" name="reset" id="hapus">hapus</button>
                                </td>
                            </tr>
                            <?php $i++; ?>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- <tr>
            <td>1</td>
            <td>Hanif</td>
            <td>Desain Grafis</td>
            <td>Bu Safira</td>
            <td>Lab A</td>
            <td>30 September 2023</td>
            <td>
                <button type="submit" name="submit">ubah</button>
                <button type="reset" name="reset">hapus</button>
            </td>
        </tr>
        <tr>
            <td>1</td>
            <td>Hanif</td>
            <td>Desain Grafis</td>
            <td>Bu Safira</td>
            <td>Lab A</td>
            <td>30 September 2023</td>
            <td>
                <button type="submit" name="submit">ubah</button>
                <button type="reset" name="reset">hapus</button>
            </td>
        </tr>
    </table>
    <br><br> -->

    <!-- <h2>Ubah data</h2>
    <form action="" method="post">
        <table>
            <tr>
                <td><label for="nama">Nama </label></td>
                <td>:</td>
                <td><input type="text" name="nama" id="nama" value="hanif"></td><br>
            </tr>
            <tr>
                <td><label for="kejuruan">Kejuruan </label></td>
                <td>:</td>
                <td><input type="text" name="kejuruan" id="kejuruan" value="Desain Grafis"></td>
            </tr>
            <tr>
                <td><label for="instruktur">Instruktur </label></td>
                <td>:</td>
                <td><input type="text" name="instruktur" id="instruktur" value="Bu Safira"></td>
            </tr>
            <tr>
                <td><label for="ruang">Ruang </label></td>
                <td>:</td>
                <td><input type="text" name="ruang" id="ruang" value="Lab B"></td>
            </tr>
            <tr>
                <td><label for="jadwal">Jadwal</label></td>
                <td>:</td>
                <td><input type="text" name="jadwal" id="jadwal" value="30 September 2023"></td>
            </tr>
            <tr>
                <td>
                <input type="submit" name="submit" value="Ubah">
                </td>
            </tr>
        </table>
    </form> -->
    

 
</body>
</html>