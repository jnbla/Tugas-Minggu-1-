<?php
include 'koneksi.php';

$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$satuan = $_POST['satuan'];
$beli = $_POST['harga_beli'];
$jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal_masuk'];
$ket = $_POST['keterangan'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"upload/".$foto);

mysqli_query($conn,"INSERT INTO barang VALUES(
NULL,
'$kode',
'$nama',
'$satuan',
'$beli',
'$jual',
'$jumlah',
'$tanggal',
'$ket',
'$foto'
)");

header("location:index.php");
?>