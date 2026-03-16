<?php
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");

echo "<script>alert('Data berhasil dihapus'); window.location='index.php?page=produk';</script>";
?>
