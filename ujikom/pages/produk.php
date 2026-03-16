<h3>Data Produk</h3>

<a href="index.php?page=tambah_produk">Tambah Produk</a>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
<th>ID</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stock</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM produk");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?= $d['id_produk']; ?></td>
<td><?= $d['nama_produk']; ?></td>
<td><?= $d['harga']; ?></td>
<td><?= $d['stock']; ?></td>
<td>
<a href="index.php?page=edit_produk&id=<?= $d['id_produk']; ?>">Edit</a>
<a href="index.php?page=hapus_produk&id=<?= $d['id_produk']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>