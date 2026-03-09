<?php
include 'koneksi.php';

$id = $_POST['id'];
$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$satuan = $_POST['satuan'];
$beli = $_POST['harga_beli'];
$jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn,"UPDATE barang SET
kode_barang='$kode',
nama_barang='$nama',
satuan='$satuan',
harga_beli='$beli',
harga_jual='$jual',
jumlah='$jumlah'
WHERE id_barang='$id'
");

header("location:index.php");
?>