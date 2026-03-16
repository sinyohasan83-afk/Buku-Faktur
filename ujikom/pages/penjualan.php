<h2>Data Penjualan</h2>

<a href="index.php?page=tambah_penjualan">✅</a>

<table border="1" cellpadding="10">
<tr>
<th>No Faktur</th>
<th>Nama Produk</th>
<th>Tanggal Faktur</th>
<th>Due Date</th>
<th>Metode Bayar</th>
<th>PPN</th>
<th>DP</th>
<th>Grand Total</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "
    SELECT p.*, 
           GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') as nama_produk
    FROM penjualan p 
    JOIN detail_penjualan d ON p.no_faktur = d.no_faktur
    JOIN produk pr ON d.no_produk = pr.id_produk
    GROUP BY p.no_faktur
");
while($d = mysqli_fetch_array($data)){
    $tgl_faktur  = !empty($d['tgl_faktur'])  ? date('d-m-Y', strtotime($d['tgl_faktur']))  : '-';
    $due_date    = !empty($d['due_date'])    ? date('d-m-Y', strtotime($d['due_date']))    : '-';
    $metode_bayar = !empty($d['metode_bayar']) ? $d['metode_bayar'] : '-';
    $ppn         = isset($d['ppn'])  ? $d['ppn']  : 0;
    $dp          = isset($d['dp'])   ? $d['dp']   : 0;
?>
<tr>
<td><?php echo $d['no_faktur']; ?></td>
<td><?php echo $d['nama_produk']; ?></td>
<td><?php echo $tgl_faktur; ?></td>
<td><?php echo $due_date; ?></td>
<td><?php echo $metode_bayar; ?></td>
<td><?php echo $ppn; ?>%</td>
<td>Rp <?php echo number_format($dp, 0, ',', '.'); ?></td>
<td>Rp <?php echo number_format($d['grand_total'], 0, ',', '.'); ?></td>
<td>
<a href="index.php?page=edit_penjualan&id=<?= $d['no_faktur']; ?>">📝</a>
<a href="index.php?page=hapus_penjualan&id=<?= $d['no_faktur']; ?>" onclick="return confirm('Yakin ingin menghapus?')">🗑️</a>
<a href="cetak_faktur.php?id=<?= $d['no_faktur']; ?>" target="_blank">🖨️</a>
</td>
</tr>
<?php } ?>

</table>