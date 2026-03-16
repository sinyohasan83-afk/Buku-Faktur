<?php
if(isset($_POST['simpan'])){
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stock = $_POST['stock'];

    $query = mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, stock) VALUES ('$nama', '$harga', '$stock')");

    if($query){
        echo "<script>alert('Data berhasil disimpan'); window.location='index.php?page=produk';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<h3>Tambah Data Produk</h3>
<form method="POST">
<table>
<tr>
    <td>Nama Produk</td>
    <td><input type="text" name="nama_produk" required></td>
</tr>
<tr>
    <td>Harga</td>
    <td><input type="number" name="harga" required></td>
</tr>
<tr>
    <td>Stock</td>
    <td><input type="number" name="stock" required></td>
</tr>
<tr>
    <td></td>
    <td><button type="submit" name="simpan">Simpan Produk</button></td>
</tr>
</table>
</form>