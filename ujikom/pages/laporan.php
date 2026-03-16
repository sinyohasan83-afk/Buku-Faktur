<?php
include "config.php";
?>

<h2>Laporan Penjualan</h2>

<br>

<table border="1" cellpadding="10" cellspacing="0">

<tr>

<th>No Faktur</th>
<th>Tanggal</th>
<th>Customer</th>
<th>Grand Total</th>
<th>Aksi</th>

</tr>

<?php

$data = mysqli_query($conn,"
SELECT faktur.*, customer.nama_customer
FROM faktur
JOIN customer
ON faktur.id_customer = customer.id_customer
ORDER BY tgl_faktur DESC
");

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $d['no_faktur']; ?></td>

<td><?php echo $d['tgl_faktur']; ?></td>

<td><?php echo $d['nama_customer']; ?></td>

<td>Rp <?php echo number_format($d['grand_total']); ?></td>

<td>

<a href="cetak_faktur.php?id=<?php echo $d['no_faktur']; ?>">
Cetak Faktur
</a>

</td>

</tr>

<?php } ?>

</table>

<br><br>

<button onclick="window.print()">Print Laporan</button>