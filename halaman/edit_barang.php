<?php 
include "config/config.php";

// Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    die("ID barang tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data barang berdasarkan ID
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
if (mysqli_num_rows($data) == 0) {
    die("Data barang tidak ditemukan.");
}

$d = mysqli_fetch_assoc($data);
?>

<h2>Edit Barang</h2>
<form method="post" action="">
    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang" value="<?= $d['nama_barang']; ?>" required><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" value="<?= $d['stok']; ?>" required><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" value="<?= $d['harga']; ?>" required><br><br>

    <input type="submit" name="update" value="Update" class="btn">
</form>

<?php
if (isset($_POST['update'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok  = (int) $_POST['stok'];
    $harga = (int) $_POST['harga'];

    $update = mysqli_query($koneksi, "UPDATE barang SET 
        nama_barang='$nama', 
        stok='$stok', 
        harga='$harga' 
        WHERE id='$id'
    ");

    if ($update) {
        echo "<script>
            alert('Data berhasil diperbarui');
            window.location='index.php?page=data_barang';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data!');
        </script>";
    }
}
?>
