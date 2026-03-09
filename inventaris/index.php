<?php include 'koneksi.php'; ?>

<h2>Data Barang</h2>

<a href="tambah.php">Tambah Barang</a>

<table border="1">
<tr>
<th>Kode</th>
<th>Nama</th>
<th>Satuan</th>
<th>Harga Beli</th>
<th>Harga Jual</th>
<th>Jumlah</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM barang");

while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?php echo $d['kode_barang']; ?></td>
<td><?php echo $d['nama_barang']; ?></td>
<td><?php echo $d['satuan']; ?></td>
<td><?php echo $d['harga_beli']; ?></td>
<td><?php echo $d['harga_jual']; ?></td>
<td><?php echo $d['jumlah']; ?></td>

<td>
<img src="upload/<?php echo $d['foto']; ?>" width="80">
</td>

<td>
<a href="edit.php?id=<?php echo $d['id_barang']; ?>">Edit</a>
<a href="hapus.php?id=<?php echo $d['id_barang']; ?>">Hapus</a>
</td>

</tr>

<?php } ?>

</table>