<?php
$id = $_GET['id'];

$faktur = mysqli_fetch_array(mysqli_query($conn, "
    SELECT p.*, c.nama_customer 
    FROM penjualan p 
    JOIN customer c ON p.id_customer = c.id_customer 
    WHERE p.no_faktur='$id'
"));

$detail = mysqli_query($conn, "
    SELECT d.*, pr.nama_produk 
    FROM detail_penjualan d 
    JOIN produk pr ON d.no_produk = pr.id_produk 
    WHERE d.no_faktur='$id'
");
?>

<h3>Detail Penjualan</h3>
<table>
<tr><td>No Faktur</td><td>: <?= $faktur['no_faktur']; ?></td></tr>
<tr><td>Customer</td><td>: <?= $faktur['nama_customer']; ?></td></tr>
<tr><td>Tanggal</td><td>: <?= $faktur['tanggal']; ?></td></tr>
</table>

<br>
<table border="1" cellpadding="8">
<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
<?php while($d = mysqli_fetch_array($detail)){ ?>
<tr>
<td><?= $d['nama_produk']; ?></td>
<td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
<td><?= $d['qty']; ?></td>
<td>Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
</tr>
<?php } ?>
<tr>
<td colspan="3"><b>Grand Total</b></td>
<td><b>Rp <?= number_format($faktur['grand_total'], 0, ',', '.'); ?></b></td>
</tr>
</table>

<br>
<a href="index.php?page=penjualan">Kembali</a>
<a href="cetak_faktur.php?id=<?= $id; ?>" target="_blank">Cetak Faktur</a>