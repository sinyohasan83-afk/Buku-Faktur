<?php

$host="localhost";
$user="root";
$password="";
$db="db_faktur_penjualan";

$conn=mysqli_connect($host,$user,$password,$db);

if(!$conn){
    echo "Koneksi gagal";
}

?>