<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Barang</h2>

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id" value="<?php echo $d['id_barang']; ?>">

Kode
<input type="text" name="kode_barang" value="<?php echo $d['kode_barang']; ?>"><br>

Nama
<input type="text" name="nama_barang" value="<?php echo $d['nama_barang']; ?>"><br>

Satuan
<input type="text" name="satuan" value="<?php echo $d['satuan']; ?>"><br>

Harga Beli
<input type="number" name="harga_beli" value="<?php echo $d['harga_beli']; ?>"><br>

Harga Jual
<input type="number" name="harga_jual" value="<?php echo $d['harga_jual']; ?>"><br>

Jumlah
<input type="number" name="jumlah" value="<?php echo $d['jumlah']; ?>"><br>

<button type="submit">Update</button>

</form>