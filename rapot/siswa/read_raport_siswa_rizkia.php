<?php 
include '../koneksi_rizkia.php';

$filter_kelas = $_GET['f_kelas'] ?? '';

if($filter_kelas != '') {
    $queryrizkia = "SELECT a.nis, a.nama, b.nama_kelas
                    FROM siswa_rizkia a
                    INNER JOIN kelas_rizkia b ON a.id_kelas = b.id_kelas
                    WHERE b.id_kelas = '$filter_kelas'
                    GROUP BY a.nis
                    ORDER BY b.nama_kelas ASC, a.nama ASC";
} else {
    $queryrizkia = "SELECT a.nis, a.nama, b.nama_kelas
                    FROM siswa_rizkia a
                    INNER JOIN kelas_rizkia b ON a.id_kelas = b.id_kelas
                    GROUP BY a.nis
                    ORDER BY b.nama_kelas ASC, a.nama ASC";
}

$sqlrizkia = mysqli_query($koneksirizkia, $queryrizkia);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nilai Siswa</title>
    <style>
        /* CSS Simpel & Modern */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 100%; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
        
        /* Styling Filter */
        .filter-box form { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        .filter-box label { font-weight: bold; font-size: 14px; }
        .filter-box select, .filter-box button { padding: 8px 12px; border-radius: 4px; border: 1px solid #ced4da; }
        
        .btn-cari { background-color: #007bff; color: white; border: none; cursor: pointer; transition: 0.3s; }
        .btn-cari:hover { background-color: #0056b3; }
        .btn-reset { background-color: red; color: white; border: none; cursor: pointer; transition: 0.3s; }
        .btn-reset:hover { background-color:rgb(179, 62, 62); }

        /* Styling Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6; }
        table th { background-color:rgb(53, 80, 167); color: white; text-transform: uppercase; font-size: 13px; }
        table tr:hover { background-color: #f1f1f1; }
        
        /* Styling Aksi */
        .btn-lihat { text-decoration: none; background: #28a745; color: white; padding: 5px 12px; border-radius: 4px; font-size: 12px; transition: 0.3s; }
        .btn-lihat:hover { background: #218838; }
        
        .empty-row { text-align: center; color: #6c757d; font-style: italic; }

    </style>
</head>
<body>

<div class="container">
    <h1>DATA NILAI SISWA</h1>

    <div class="filter-box">
        <form method="GET" action="">
            <div>
                <label>FILTER :</label>
                <select name="f_kelas">
                    <option value="">Semua Kelas</option>
                    <?php
                    $list_kelas = mysqli_query($koneksirizkia, "SELECT * FROM kelas_rizkia");
                    while($k = mysqli_fetch_array($list_kelas)){
                        $selected = ($filter_kelas == $k['id_kelas']) ? 'selected' : '';
                        echo "<option value='".$k['id_kelas']."' $selected>".$k['nama_kelas']."</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn-cari">Cari Data</button>
            <button class="btn-reset"><a href="read_raport_siswa_rizkia.php" style="text-decoration:none; color:white;">Reset Filter</a></button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama</th>
                <th width="15%">Kelas</th>
                <th width="15%">NIS</th>
                <th width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if(mysqli_num_rows($sqlrizkia) > 0) {
                while($sqlra = mysqli_fetch_assoc($sqlrizkia)) { ?>
                    <tr>
                        <td><?= $no++; ?></td> 
                        <td><strong><?= strtoupper($sqlra['nama']); ?></strong></td>
                        <td><?= $sqlra['nama_kelas']; ?></td>
                        <td><?= $sqlra['nis']; ?></td>
                        <td>
                            <a href="../../rapot/read_raport_rizkia.php?nis=<?= $sqlra['nis']; ?>" class="btn-lihat">LIHAT</a>
                        </td>
                    </tr>
                <?php } 
            } else {
                echo "<tr><td colspan='7' class='empty-row'>Data tidak ditemukan</td></tr>";
            } ?>
        </tbody>
    </table>
</div>

</body>
</html>