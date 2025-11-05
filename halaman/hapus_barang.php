<?php
include "config/config.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM barang WHERE id='$id'");
echo "<script>alert('Data berhasil dihapus');window.location='index.php?page=data_barang';</script>";
?>
