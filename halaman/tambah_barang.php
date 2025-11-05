<?php include "config/config.php"; ?>
<h2>Tambah Barang</h2>

<form method="post" action="">
	<label>Nama Barang</label><br>
	<input type="text" name="nama_barang" required><br><br>

	<label>Stok</label><br>
	<input type="number" name="stok" required><br><br>

	<label>Harga</label><br>
	<input type="number" name="harga" required><br><br>

	<input type="submit" name="simpan" value="Simpan" class="btn">
</form>

<?php
if(isset($_POST['simpan'])){
	$nama = $_POST['nama_barang'];
	$stok = $_POST['stok'];
	$harga = $_POST['harga'];

	mysqli_query($koneksi, "INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama','$stok','$harga')");
	echo "<script>alert('Data berhasil disimpan');window.location='index.php?page=data_barang';</script>";
}
?>
