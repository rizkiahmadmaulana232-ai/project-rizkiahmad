<?php 
include 'koneksi_rizkia.php';

$nis        = $_GET['nis'];
$filter_semester = $_GET['f_semester'] ?? '';
$filter_tahun    = $_GET['f_tahun']    ?? '';

$dataSiswa = mysqli_query($koneksirizkia,
    "SELECT a.nis, a.nama, b.nama_kelas 
    FROM siswa_rizkia a 
    INNER JOIN kelas_rizkia b ON a.id_kelas = b.id_kelas 
    WHERE a.nis = '$nis'");

$query_kondisi = "WHERE a.nis = '$nis'";
if($filter_semester != '') { $query_kondisi .= " AND a.semester = '$filter_semester'"; }
if($filter_tahun != '')    { $query_kondisi .= " AND a.tahun_ajaran = '$filter_tahun'"; }

$dataNilai = mysqli_query($koneksirizkia, 
    "SELECT a.id_nilai, b.nama_mapel, a.nilai_tugas, 
            a.nilai_uts, a.nilai_uas, a.semester, a.tahun_ajaran
    FROM nilai_rizkia a 
    INNER JOIN mapel_rizkia b ON a.id_mapel = b.id_mapel 
    $query_kondisi"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Raport Siswa</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; color: #2c3e50; text-align: center; flex-grow: 1; }
        
        .btn-link { text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 14px; color: white; transition: 0.3s; display: inline-block; }
        .btn-back { background: #6c757d; }
        .btn-add { background: #28a745; }


        .action-row { display: flex; flex-direction: column; align-items: center; gap: 15px; margin-bottom: 30px; }
        
        .filter-box form { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        .filter-box label { font-weight: bold; font-size: 14px; }
        .filter-box select, .filter-box button { padding: 8px 12px; border-radius: 4px; border: 1px solid #ced4da; }

        .siswa-info-container { margin-bottom: 20px; }
        .table-siswa { border-collapse: collapse; margin: 0 auto; } /* Center tabel siswa */
        .table-siswa td { padding: 5px 10px; font-size: 16px; text-align: left; }

        .btn-search { background: #007bff; border: none; padding: 6px 15px; color: white; border-radius: 4px; cursor: pointer; transition: 0.3s; }
        .btn-search:hover {background-color: #0056b3; }
        .btn-reset { background-color: red; color: white; border: none; cursor: pointer; transition: 0.3s; }
        .btn-reset:hover { background-color:rgb(179, 62, 62); }

        .main-table { width: 100%; border-collapse: collapse; }
        .main-table th { background: #343a40; color: white; padding: 12px; font-size: 14px; }
        .main-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        .text-left { text-align: left; }
        tr:hover { background: #f1f1f1; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-top">
        <a href="siswa/read_raport_siswa_rizkia.php" class="btn-link btn-back">&larr; KEMBALI</a>
        <h1>E-RAPORT</h1>
        <a href="create_raport_rizkia.php?nis=<?= $nis; ?>" class="btn-link btn-add">+ Tambah Data</a>
    </div>

    <?php if($ra = mysqli_fetch_array($dataSiswa)): ?>
    <div class="siswa-info-container">
        <table class="table-siswa">
            <tr>
                <td><strong>Nama</strong></td>
                <td>: <?= strtoupper($ra['nama']); ?></td>
            </tr>
            <tr>
                <td><strong>No. Induk</strong></td>
                <td>: <?= $ra['nis']; ?></td>
            </tr>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>: <?= $ra['nama_kelas']; ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Filter Box: Pindahkan ke bawah info siswa -->
    <div class="filter-box" style="margin-bottom:25px; text-align:center;">
        <form method="GET" style="display:inline-block;">
            <input type="hidden" name="nis" value="<?= $nis; ?>">
            <label style="font-weight:bold; margin-right:10px;">Filter:</label>
            <select name="f_semester" style="margin-right:10px;">
                <option value="">Semua Semester</option>
                <option value="1" <?= $filter_semester == '1' ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= $filter_semester == '2' ? 'selected' : '' ?>>Semester 2</option>
            </select>
            <select name="f_tahun" style="margin-right:10px;">
                <option value="">Semua Tahun</option>
                <option value="2024-2025" <?= $filter_tahun == '2024-2025' ? 'selected' : '' ?>>2024-2025</option>
                <option value="2025-2026" <?= $filter_tahun == '2025-2026' ? 'selected' : '' ?>>2025-2026</option>
            </select>
            <button type="submit" class="btn-search" style="margin-right:10px;">Cari</button>
            <button class="btn-reset"><a href="read_raport_rizkia.php?nis=<?= $nis; ?>" style="color:white; font-size:12px; text-decoration:none;">Reset</a></button>
        </form>
    </div>
    <!-- End Filter Box -->

    <table class="main-table">
        <thead>
            <tr>
                <th>Mapel</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Rata-rata</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($dataNilai) > 0) {
                while($sql = mysqli_fetch_array($dataNilai)) {
                    $ratarata = number_format(($sql['nilai_tugas'] + $sql['nilai_uts'] + $sql['nilai_uas']) / 3, 2);
            ?>
                <tr>
                    <td class="text-left"><?= $sql['nama_mapel'];?></td>
                    <td><?= $sql['semester'];?></td>
                    <td><?= $sql['tahun_ajaran'];?></td>
                    <td><?= $sql['nilai_tugas'];?></td>
                    <td><?= $sql['nilai_uts'];?></td>
                    <td><?= $sql['nilai_uas'];?></td>
                    <td style="font-weight:bold;"><?= $ratarata;?></td>
                    <td>
                        <a href="update_raport_rizkia.php?id_nilai=<?= $sql['id_nilai'];?>&nis=<?= $nis;?>" style="color:orange; text-decoration:none;">EDIT</a> | 
                        <a href="delete_raport_rizkia.php?id_nilai=<?= $sql['id_nilai'];?>&nis=<?= $nis;?>" onclick="return confirm('Hapus?')" style="color:red; text-decoration:none;">HAPUS</a>
                    </td>
                </tr>
            <?php } } else { ?>
                <tr><td colspan="8">Belum ada data nilai.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>