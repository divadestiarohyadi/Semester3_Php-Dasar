<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .data {
            text-align: center;
        }
        table{
            width: 100%;
        }
    </style>
</head>
<body>
    
    <div class="data">
        <h1>FORMULIR PENDAFTARAN ONLINE</h1>
    </div>
    <table border="1" cellpadding="5" cellspacing="0">
        <form action="" method="post">
            <tr>
                <td style="width:50%;">
                    <label for="kejuruan">Kejuruan yang akan dipilih : </label><br>
                    <select name="" id="">
                        <option value="" size="100">-- Pilih Kejuruan yang akan dipilih --</option>
                    </select>
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="nama">NIK   :</label><br>
                    <input type="text" placeholder="Nomor Induk Kependudukan" id="nik" size="30" width="50%">
                    
                </td>
                <td>
                    
                    <label for="nama">Status KTP    :</label><br>
                    <input type="radio" id="ktp" value="Karawang">Karawang <br>
                    <input type="radio" id="ktp" value="Karawang">Luar Karawang
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="nama">Nama Lengkap  :</label><br>
                    <input type="text" placeholder="Nama Lengkap" id="nama" size="50%">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Tempat Lahir  :</label><br>
                    <input type="text" placeholder="Tempat Lahir" id="tempat_lahir">
                    
                </td>
                <td>
                    
                    <label for="">Tanggal Lahir  :</label><br>
                    <input type="date" id="tanggal_lahir">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="nama">Jenis Kelamin    :</label><br>
                    <input type="radio" id="nama" value="Karawang">Laki Laki<br>
                    <input type="radio" id="nama" value="Karawang">Perempuan
                    
                </td>
                <td>
                    
                    <label for="nama">Status Pernikahan    :</label><br>
                    <input type="radio" id="nama" value="Karawang">Menikah <br>
                    <input type="radio" id="nama" value="Karawang">Sudah Memikah
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Tinggi Badan  :</label><br>
                    <input type="text" placeholder="Tinggi Badan" id="tinggi_badan"> CM <br>
                    
                </td>
                <td>
                    
                    <label for="">Berat Badan  :</label><br>
                    <input type="text" placeholder="Berat Badan" id="berat_badan"> CM
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">No Telepon  :</label><br>
                    <input type="text" placeholder="No Telepon" id="no_telepon">
                    
                </td>
                <td>
                    
                    <label for="">Email  :</label><br>
                    <input type="text" placeholder="Email Address" id="email">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Alamat  :</label><br>
                    <textarea name="" id="" cols="50" rows="5" placeholder="Nama Lengkap, RT/RW"></textarea>
                    
                </td>
                <td>
                    
                    <label for="">Kecamatan  :</label><br>
                    <input type="text" placeholder="Kecamatan" id="kecamatan"><br><br>
                    <label for="">Desa/Keluarahan  :</label><br>
                    <input type="text" placeholder="Desa/Kelurahan" id="desa">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Nama Orangtua  :</label><br>
                    <input type="text" placeholder="Nama Orangtua" id="nama_orangtua">
                    
                </td>
                <td>
                    
                    <label for="">No Telepon Orang Tua  :</label><br>
                    <input type="text" placeholder="No Telepone Orang Tua" id="no_orangtua">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="kejuruan">Pendidikan Terakhir : </label><br>
                    <select name="" id="" style="width:500px;">
                        <option value="" size="100">-- Pilih Pendidikan Terakhir --</option>
                    </select>
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Nama Sekolah  :</label><br>
                    <input type="text" placeholder="Nama Sekolah" id="nama_sekolah">
                    
                </td>
                <td>
                    
                    <label for="">Jurusan/Prodi  :</label><br>
                    <input type="text" placeholder="Jurusan/Prodi" id="jurusan">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="kejuruan">Tujuan Setelah Pelatihan : </label><br>
                    <select name="" id="" style="width:500px;">
                        <option value="" size="100">-- Pilih Tujuan --</option>
                    </select>
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <label for="">Upload KTP    :</label><br>
                    <input type="file" placeholder="Jurusan/Prodi" id="jurusan">
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                    <input type="radio">Bersedia Mengikuti aturan dan tatatertib pelatihan
                    
                </td>
            </tr>
            <tr>
                <td>
                    
                <button type="submit" name="submit">Kirim Data</button>
                    
                </td>
            </tr>
        </form>
    </table>
</body>
</html>