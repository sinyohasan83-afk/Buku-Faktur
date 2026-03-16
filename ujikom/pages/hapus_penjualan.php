<?php
$id = $_GET['id'];

// Hapus detail dulu baru header
mysqli_query($conn, "DELETE FROM detail_penjualan WHERE no_faktur='$id'");
mysqli_query($conn, "DELETE FROM penjualan WHERE no_faktur='$id'");

echo "<script>alert('Data berhasil dihapus'); window.location='index.php?page=penjualan';</script>";
?>