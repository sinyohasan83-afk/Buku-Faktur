<h2>Data Perusahaan</h2>

<a href="index.php?page=tambah_perusahaan">➕</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Nama Perusahaan</th>
<th>Alamat</th>
<th>No Telp</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM perusahaan");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['id_perusahaan']; ?></td>
<td><?php echo $d['nama_perusahaan']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td><?php echo $d['no_telp']; ?></td>
<td>
<a href="index.php?page=edit_perusahaan&id=<?= $d['id_perusahaan']; ?>">Edit</a>
<a href="index.php?page=hapus_perusahaan&id=<?= $d['id_perusahaan']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>