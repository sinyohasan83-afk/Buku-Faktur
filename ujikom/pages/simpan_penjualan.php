<?php
include "../config.php";

$tanggal=$_POST['tanggal'];
$customer=$_POST['customer'];
$produk=$_POST['produk'];
$qty=$_POST['qty'];

$p=mysqli_query($conn,"SELECT * FROM produk WHERE id_produk='$produk'");
$data=mysqli_fetch_array($p);

$harga=$data['price'];
$total=$harga*$qty;

mysqli_query($conn,"
INSERT INTO faktur
VALUES('','$tanggal','','','','$total','admin','$customer','1')
");

$id=mysqli_insert_id($conn);

mysqli_query($conn,"
INSERT INTO detail_faktur
VALUES('$produk','$id','$qty','$harga')
");

header("location:../index.php?page=penjualan");