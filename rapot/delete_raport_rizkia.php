<?php 
include 'koneksi_rizkia.php';
$nilai = $_GET['id_nilai'];
mysqli_query($koneksirizkia, "DELETE FROM nilai_rizkia WHERE id_nilai='$nilai'");

echo "<script>alert('Data Berhasil Dihapus!');window.location='read_raport_rizkia.php';</script>";
?>