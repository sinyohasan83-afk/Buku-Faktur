<?php
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stock = $_POST['stock'];

    mysqli_query($conn, "
        UPDATE produk SET
        nama_produk = '$nama',
        harga = '$harga',
        stock = '$stock'
        WHERE id_produk = '$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php?page=produk';</script>";
    exit;
}
?>

<h2>Edit Produk</h2>
<form method="POST">
<table>
<tr>
    <td>Nama Produk</td>
    <td><input type="text" name="nama" value="<?php echo $d['nama_produk']; ?>"></td>
</tr>
<tr>
    <td>Harga</td>
    <td><input type="number" name="harga" value="<?php echo $d['harga']; ?>"></td>
</tr>
<tr>
    <td>Stock</td>
    <td><input type="number" name="stock" value="<?php echo $d['stock']; ?>"></td>
</tr>
<tr>
    <td></td>
    <td><button name="update">Update</button></td>
</tr>
</table>
</form>