<h2>Data Customer</h2>

<a href="index.php?page=tambah_customer">Tambah Customer</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Nama Customer</th>
<th>Perusahaan</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM customer");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['id_customer']; ?></td>
<td><?php echo $d['nama_customer']; ?></td>
<td><?php echo $d['perusahaan_cust']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td>
<a href="index.php?page=edit_customer&id=<?= $d['id_customer']; ?>">Edit</a>
<a href="index.php?page=hapus_customer&id=<?= $d['id_customer']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
<a href="cetak_customer.php?id=<?= $d['id_customer']; ?>" target="_blank">Cetak</a>
</td>
</tr>
<?php } ?>

</table>    