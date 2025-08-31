<?php 
    require 'function.php';
    include 'navbar.php';
        // Cek apakah tombol submit sudah ditekan atau belum
        if(isset($_POST["submit"])){
        
            // Ambil data dari variabel conn dan query
            // if(mysqli_affected_rows($conn) > 0){
    
            // Tidak memerlukan syntax diatas, diubah menjadi dibawah
            if(tambah($_POST) > 0){
                // data didalam elemen form diambil, dimasukkan ke function tambah dan dikirimkan melalui $_POST kemudian ditangkap oleh $data di lat02 
                // kemudian di cek apakah nilai post lebih besar dari 0 atau = 1 yg menandakan data berhasil ditambahkan
                
                echo "
                    <script>
                        alert('Berhasil Mendaftar')
                        document.location.href = 'form_pendaftaran.php';
                    </script>
                    ";
                }else{
                    echo " 
                    <script>
                        alert('Gagal Mendaftar');
                        document.location.href = 'form_pendaftaran.php';
                    </script>
                ";
            }
        }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Online</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            background-color: #333;
            color: #fff;
            padding: 15px;
        }

        table {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table, th, td {
            border-collapse: collapse;
            padding: 10px;
            border: 1px solid #ddd;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        input[type="file"] {
            width: auto;
        }

        input[type="submit"] {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
            color : blue;
        }
        
        footer{
            text-align: center;
            background-color: #333;
            color: #fff;
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>FORMULIR PENDAFTARAN ONLINE</h2>
    </div>
    <table>
        <form action="" method="post" onsubmit='return validasi()';>
            <tr>
                <td>
                    <label for="kejuruan">Kejuruan yang akan dipilih : </label><br>
                    <select name="kejuruan" id="kejuruan">
                        <option value="">-- Pilih Kejuruan yang akan dipilih --</option>
                        <option value="Desain Grafis" id="Desain Grafis" name="kejuruan">Desain Grafis</option>
                        <option value="Tata Kecatikan" id="Tata Kecatikan" name="kejuruan">Tata Kecatikan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="nik">NIK   :</label>
                    <input type="text" placeholder="Masukkan NIK anda" id="nik" name="nik" maxlength=16>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="nama">Nama   :</label>
                    <input type="text" placeholder="Nama Lengkap" id="nama" name="nama">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="tempat_lahir">Tempat Lahir   :</label>
                    <input type="text" placeholder="Tempat Lahir" id="tempat_lahir" name="tempat_lahir">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="tanggal_lahir">Tanggal Lahir   :</label>
                    <input type="date" placeholder="Tanggal Lahir" id="tanggal_lahir" name="tanggal_lahir">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="radio">Jenis Kelamin    :</label><br>
                    <input type="radio" id="laki_laki" name="jenis_kelamin" value="Laki Laki">Laki Laki<br>
                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">Perempuan
                </td>
            </tr>
            <tr>
                <td>
                    <label for="nama">Status Pernikahan    :</label><br>
                    <input type="radio" id="menikah" name="status_nikah" value="Menikah" >Menikah <br>
                    <input type="radio" id="belum_menikah" name="status_nikah" value="Belum Menikah">Belum Memikah
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Tinggi Badan  :</label><br>
                    <input type="text" placeholder="Contoh  : 176" id="tinggi_badan" name="tinggi_badan"><br>
                </td>
            </tr>
            <tr>
            <td>
                    <label for="">Berat Badan  :</label><br>
                    <input type="text" placeholder="Contoh  : 50" id="berat_badan" name="berat_badan">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">No Telepon  :</label><br>
                    <input type="text" placeholder="0896*********" id="no_telp" name="no_telp">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Email  :</label><br>
                    <input type="email" placeholder="Contoh  : pesertapelatihan@gmail.com" id="email" name="email">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Alamat  :</label><br>
                    <textarea name="alamat" id="alamat" cols="50" rows="5" placeholder="Jalan, RT/RW"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                <label for="">Desa/Kelurahan  :</label><br>
                    <input type="text" placeholder="Desa/Kelurahan" id="desa" name="desa">
                </td>
            </tr>
            <tr>
                <td>
                <label for="">Kecamatan  :</label><br>
                    <input type="text" placeholder="Kecamatan" id="kecamatan" name="kecamatan">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Nama Orangtua  :</label><br>
                    <input type="text" placeholder="Nama Orangtua" id="nama_ortu" name="nama_ortu">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">No Telepon Orang Tua  :</label><br>
                    <input type="text" placeholder="No Telepone Orang Tua" id="no_ortu" name="no_ortu">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="pendidikan">Pendidikan Terakhir : </label><br>
                    <select style="width:500px;" name="pendidikan" id="pendidikan">
                        <option value="">-- Pilih Pendidikan Terakhir --</option>
                        <option value="SMA" id="SMA" name="pendidikan">SMA</option>
                        <option value="SMK" id="SMK" name="pendidikan">SMK</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Nama Sekolah  :</label><br>
                    <input type="text" placeholder="Asal Sekolah Anda" id="nama_sekolah" name="nama_sekolah">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Jurusan/Prodi  :</label><br>
                    <input type="text" placeholder="Jurusan/Prodi" id="jurusan" name="jurusan">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="tujuan">Tujuan Setelah Pelatihan : </label><br>
                    <select name="tujuan" id="tujuan" style="width:500px;">
                        <option value="" size="100">-- Pilih Tujuan --</option>
                        <option value="kerja" id="kerja" name="tujuan">Kerja</option>
                        <option value="kuliah" id="kuliah" name="tujuan">Kuliah</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">Upload KTP    :</label><br>
                    <input type="file" id="ktp" name="ktp">
                </td>
            </tr>
            <tr>
                <td>
                    <label>
                        <input type="checkbox" name="agree" required>
                        Bersedia Mengikuti aturan dan tatatertib pelatihan
                    </label>
                </td>
            </tr>
            <tr>
                <td>
                <input type="submit" name="submit"></input>
                </td>
            </tr>
    </table>
    <footer>
        Copyright 2023 @ Diva Destia Rohyadi | Muhammad Fajar Ramadhan | Muhammad Hanif Solatan | Kristian Maulana | Rini Ayu Parwati | Syafira
    </footer>
</body>
</html>
