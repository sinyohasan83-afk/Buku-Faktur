<?php
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM perusahaan WHERE id_perusahaan='$id'");

echo "<script>alert('Data berhasil dihapus'); window.location='index.php?page=perusahaan';</script>";
?>  