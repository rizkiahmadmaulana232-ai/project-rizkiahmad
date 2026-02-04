<?php
include 'koneksi_rizkia.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
        }
        .container {
            margin: 40px auto;
            width: 400px;
            background: #fff;
            padding: 30px 25px 20px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        h2 {
            margin-bottom: 18px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: none;
            box-shadow: none;
        }
        td {
            padding: 8px 0;
            vertical-align: top;
        }
        input[type="number"], [type="text"]{
            padding: 7px 10px;
            width: 95%;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        select {
            padding:7px 10px;
            border: 1px solid #ccc;
            width: 103%;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus, select:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .jk {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        input[type="radio"] {
            margin-left: 6px;
        }
        button {
            margin-top: 18px;
            padding: 10px 22px;
            background-color:#007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            transition: background 0.2s;
        }
        button:hover {
            background-color:#0056b3;
        }
        a {
            display: inline-block;
            margin-top: 12px;
            color:rgb(78, 70, 70);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }
        a:hover {
            color: rgb(78, 70, 70);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <center>
    <div class="container">
    <form action="" method="POST">
        <table>
            <tr>
                <h2>Tambah Data Nilai</h2>
            </tr>
            <tr>
                <td>Nis:</td>
                <td><select name="nisrizkia">
                    <option value="">-- Pilih Siswa --</option>
                    <?php 
                        $datasiswa = mysqli_query($koneksirizkia, "SELECT * FROM siswa_rizkia");
                        while($s = mysqli_fetch_array($datasiswa)) {
                            echo "<option value='".$s['nis']."'>".$s['nama']."</option>";
                        }
                        ?>
                </select>
                </td>
            </tr>
             <tr>
                <td>Kelas:</td>
                <td><select name="kelasrizkia">
                    <option value="">-- Pilih Kelas --</option>
                    <?php 
                        $datakelas = mysqli_query($koneksirizkia, "SELECT * FROM kelas_rizkia");
                        while($k = mysqli_fetch_array($datakelas)) {
                            echo "<option value='".$k['id_kelas']."'>".$k['nama_kelas']."</option>";
                        }
                        ?>
                </select>
                </td>
            </tr>
            <tr>
                <td>ID Mapel:</td>
                <td><select name="id_mapelrizkia">
                    <option value="">-- Pilih Mapel --</option>
                    <?php
                    $datamapel = mysqli_query($koneksirizkia, "SELECT * FROM mapel_rizkia");
                    while($m = mysqli_fetch_array($datamapel)){
                        echo "<option value='".$m['id_mapel']."'>".$m['nama_mapel']."</option>";
                    }
                    ?>
                </select></td>
            </tr>
            <tr>
                <td>Nilai Tugas:</td>
                <td><input type="number" name="tugasrizkia" placeholder="Masukan Nilai Harian" required></td>
            </tr>
            <tr>
                <td>Nilai UTS:</td>
                <td><input type="number" name="utsrizkia" placeholder="Masukkan Nilai UTS" required></td>
            </tr>
            <tr>
                <td>Nilai UAS:</td>
                <td><input type="number" name="uasrizkia" placeholder="Masukkan Nilai UAS" required></td>
            </tr>
            <tr>
                <td>Deskripsi:</td>
                <td><input type="text" name="deskrizkia" placeholder="Masukkan Deskripsi" required></td>
            </tr>
            <tr>
                <td>Semester:</td>
                <td><select name="semesterrizkia">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select></td>
            </tr>
            <tr>
                <td>Tahun Ajaran:</td>
                <td><select name="tarizkia">
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                </select></td>
            </tr>
        </table>
        <button type="submit" name="rizkiasimpan">Simpan</button><br>
        <a href="read_raport_rizkia.php<?php if(isset($_POST['nisrizkia']) && $_POST['nisrizkia'] != '') echo '?nis=' . $_POST['nisrizkia']; ?>">&larr; Kembali ke daftar nilai</a>
    </form>
    </div>
    </center>
    <?php
    if (isset($_POST['rizkiasimpan'])){
        $nisrizkia = $_POST['nisrizkia'];
        $id_kelasrizkia = $_POST['kelasrizkia'];
        $id_mapelrizkia = $_POST['id_mapelrizkia'];
        $nilaitugasrizkia = $_POST['tugasrizkia'];
        $nilaiutsrizkia = $_POST['utsrizkia'];
        $nilaiuasrizkia = $_POST['uasrizkia'];
        $narizkia = number_format(($nilaitugasrizkia + $nilaiutsrizkia + $nilaiuasrizkia) / 3, 2);
        $deskrizkia = $_POST['deskrizkia'];
        $semesterrizkia = $_POST['semesterrizkia'];
        $tarizkia = $_POST['tarizkia'];

        $cekrizkia = mysqli_query($koneksirizkia, "SELECT * FROM nilai_rizkia WHERE nis='$nisrizkia' && id_mapel='$id_mapelrizkia' && semester = '$semesterrizkia' && tahun_ajaran='$tarizkia'");
        if (mysqli_num_rows($cekrizkia) > 0) {
            echo "<script>alert('Nilai Siswa tersebut sudah terdaftar, silakan isi dengan Siswa lain!');
            window.location='../rapot/create_raport_rizkia.php';</script>";
        } else {
            $sql = "INSERT INTO nilai_rizkia (nis, id_kelas, id_mapel, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, deskripsi, semester, tahun_ajaran) VALUES ('$nisrizkia', '$id_kelasrizkia', '$id_mapelrizkia', '$nilaitugasrizkia', '$nilaiutsrizkia', '$nilaiuasrizkia', '$narizkia', '$deskrizkia', '$semesterrizkia', '$tarizkia')";
            if (mysqli_query($koneksirizkia, $sql)) {
                echo "<script>alert('Data Berhasil Disimpan!');
                window.location='rapot/read_raport_rizkia.php';</script>";
            } else {
                echo "<script>alert('Data Gagal Disimpan!');
                window.location='../rapot/create_raport_rizkia.php';</script>";
            }
        }
    }
    ?>
</body>
</html>