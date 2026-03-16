<?php
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM customer WHERE id_customer='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama       = $_POST['nama_customer'];
    $perusahaan = $_POST['perusahaan_cust'];
    $alamat     = $_POST['alamat'];

    mysqli_query($conn, "
        UPDATE customer SET
        nama_customer = '$nama',
        perusahaan_cust = '$perusahaan',
        alamat = '$alamat'
        WHERE id_customer = '$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php?page=customer';</script>";
    exit;
}
?>

<h3>Edit Data Customer</h3>
<form method="POST">
<table>
<tr>
    <td>Nama Customer</td>
    <td><input type="text" name="nama_customer" value="<?php echo $d['nama_customer']; ?>" required></td>
</tr>
<tr>
    <td>Perusahaan</td>
    <td><input type="text" name="perusahaan_cust" value="<?php echo $d['perusahaan_cust']; ?>" required></td>
</tr>
<tr>
    <td>Alamat</td>
    <td><textarea name="alamat" required><?php echo $d['alamat']; ?></textarea></td>
</tr>
<tr>
    <td></td>
    <td><button name="update">Update</button></td>
</tr>
</table>
</form>