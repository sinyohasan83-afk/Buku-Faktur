<?php
include "config.php";

$id = $_GET['id'];

$faktur = mysqli_fetch_array(mysqli_query($conn, "
    SELECT p.*, 
           c.nama_customer, c.alamat as alamat_customer,
           pr.nama_perusahaan, pr.alamat as alamat_perusahaan, pr.no_telp
    FROM penjualan p 
    JOIN customer c ON p.id_customer = c.id_customer 
    JOIN perusahaan pr ON p.id_perusahaan = pr.id_perusahaan
    WHERE p.no_faktur='$id'
"));

$detail = mysqli_query($conn, "
    SELECT d.*, prod.nama_produk 
    FROM detail_penjualan d 
    JOIN produk prod ON d.no_produk = prod.id_produk 
    WHERE d.no_faktur='$id'
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Faktur #<?= $faktur['no_faktur']; ?></title>
<style>
    body { font-family: Arial; margin: 40px; }
    h2, h3, p.center { text-align: center; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 8px; }
    th { background: #f2f2f2; }
    .noborder td { border: none; }
    .tombol { text-align: center; margin-bottom: 20px; }
    @media print { .tombol { display: none; } }
</style>
</head>
<body>

<div class="tombol">
    <button onclick="window.print()">🖨️ Cetak</button>
    <button onclick="window.close()">✖ Tutup</button>
</div>

<h2>FAKTUR PENJUALAN</h2>
<h3><?= $faktur['nama_perusahaan']; ?></h3>
<p class="center"><?= $faktur['alamat_perusahaan']; ?> | Telp: <?= $faktur['no_telp']; ?></p>
<hr>

<table class="noborder" style="width:60%">
<tr><td>No Faktur</td>   <td>: <?= $faktur['no_faktur']; ?></td></tr>
<tr><td>Tanggal Faktur</td><td>: <?= date('d-m-Y', strtotime($faktur['tgl_faktur'])); ?></td></tr>
<tr><td>Due Date</td>    <td>: <?= date('d-m-Y', strtotime($faktur['due_date'])); ?></td></tr>
<tr><td>Metode Bayar</td><td>: <?= $faktur['metode_bayar']; ?></td></tr>
<tr><td>User/Sales</td>  <td>: <?= $faktur['user']; ?></td></tr>
<tr><td>Customer</td>    <td>: <?= $faktur['nama_customer']; ?></td></tr>
<tr><td>Alamat</td>      <td>: <?= $faktur['alamat_customer']; ?></td></tr>
</table>

<br>
<table>
<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
<?php $no = 1; while($d = mysqli_fetch_array($detail)){ ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama_produk']; ?></td>
<td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
<td><?= $d['qty']; ?></td>
<td>Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
</tr>
<?php } ?>
<tr>
<td colspan="4" style="text-align:right">PPN</td>
<td>Rp <?= number_format($faktur['ppn'], 0, ',', '.'); ?></td>
</tr>
<tr>
<td colspan="4" style="text-align:right">DP</td>
<td>Rp <?= number_format($faktur['dp'], 0, ',', '.'); ?></td>
</tr>
<tr>
<td colspan="4" style="text-align:right"><b>Grand Total</b></td>
<td><b>Rp <?= number_format($faktur['grand_total'], 0, ',', '.'); ?></b></td>
</tr>
</table>

<br><br>
<table class="noborder">
<tr>
<td style="text-align:center">
    <p>Hormat Kami,</p>
    <br><br><br>
    <p><?= $faktur['nama_perusahaan']; ?></p>
</td>
<td style="text-align:center">
    <p>Penerima,</p>
    <br><br><br>
    <p><?= $faktur['nama_customer']; ?></p>
</td>
</tr>
</table>

</body>
</html>