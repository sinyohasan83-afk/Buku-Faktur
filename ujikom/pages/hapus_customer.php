<?php
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM customer WHERE id_customer='$id'");

echo "<script>alert('Data berhasil dihapus'); window.location='index.php?page=customer';</script>";
?>