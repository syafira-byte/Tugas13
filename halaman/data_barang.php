<?php include "config/config.php"; ?>
<h2>Data Barang</h2>
<a href="index.php?page=tambah_barang" class="btn">+ Tambah Barang</a>
<br><br>
<table>
	<tr>
		<th>ID</th>
		<th>Nama Barang</th>
		<th>Stok</th>
		<th>Harga</th>
		<th>Aksi</th>
	</tr>
	<?php
	$data = mysqli_query($koneksi, "SELECT * FROM barang");
	while($d = mysqli_fetch_array($data)){
	?>
	<tr>
		<td><?= $d['id']; ?></td>
		<td><?= $d['nama_barang']; ?></td>
		<td><?= $d['stok']; ?></td>
		<td><?= $d['harga']; ?></td>
		<td>
			<a class="btn" href="index.php?page=edit_barang&id=<?= $d['id']; ?>">Edit</a>
			<a class="btn" style="background:#d62828" href="index.php?page=hapus_barang&id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
		</td>
	</tr>
	<?php } ?>
</table>
