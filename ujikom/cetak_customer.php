<?php
include "config.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn, "
    SELECT * FROM customer WHERE id_customer='$id'
"));

$perusahaan = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM perusahaan LIMIT 1"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Customer</title>
<style>
    body { font-family: Arial; margin: 40px; }
    h2, h3, p { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 8px; }
    th { background: #f2f2f2; }
    .tombol { text-align: center; margin-bottom: 20px; }
    @media print { .tombol { display: none; } }
</style>
</head>
<body>

<div class="tombol">
    <button onclick="window.print()">🖨️ Cetak</button>
    <button onclick="window.close()">✖ Tutup</button>
</div>

<h2><?= $perusahaan['nama_perusahaan']; ?></h2>
<p><?= $perusahaan['alamat']; ?> | Telp: <?= $perusahaan['no_telp']; ?></p>
<hr>
<h3>Data Customer</h3>

<table>
<tr>
    <th>ID</th>
    <th>Nama Customer</th>
    <th>Perusahaan</th>
    <th>Alamat</th>
</tr>
<tr>
    <td><?= $data['id_customer']; ?></td>
    <td><?= $data['nama_customer']; ?></td>
    <td><?= $data['perusahaan_cust']; ?></td>
    <td><?= $data['alamat']; ?></td>
</tr>
</table>

</body>
</html>
