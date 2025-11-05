<!DOCTYPE html>
<html>
<head>
	<title>CRUD Barang Dinamis</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<script type="text/javascript" src="jquery.js"></script>
</head>
<body>
<div class="content">
	<header>
		<h1 class="judul">📚 CRUD Barang Dinamis</h1>
		<h3 class="deskripsi">Contoh Halaman Web Dinamis Dengan PHP</h3>
	</header>
 
	<div class="menu">
		<ul>
			<li><a href="index.php?page=home">Home</a></li>
			<li><a href="index.php?page=data_barang">Data Barang</a></li>
			<li><a href="index.php?page=tambah_barang">Tambah Barang</a></li>
			<li><a href="index.php?page=tentang">Tentang</a></li>
		</ul>
	</div>

	<div class="badan">
		<?php 
			if(isset($_GET['page'])){
				switch ($_GET['page']) {
					case 'home': include "halaman/home.php"; break;
					case 'data_barang': include "halaman/data_barang.php"; break;
					case 'tambah_barang': include "halaman/tambah_barang.php"; break;
					case 'edit_barang': include "halaman/edit_barang.php"; break;
					case 'hapus_barang': include "halaman/hapus_barang.php"; break;
					case 'tentang': include "halaman/tentang.php"; break;
					default: echo "<center><h3>Halaman tidak ditemukan!</h3></center>"; break;
				}
			}else{
				include "halaman/home.php";
			}
		?>
	</div>

	<footer>
		<p>&copy; <?= date('Y'); ?> CRUD Barang Dinamis | by <b>Fezora IT Solution</b></p>
	</footer>
</div>
</body>
</html>
