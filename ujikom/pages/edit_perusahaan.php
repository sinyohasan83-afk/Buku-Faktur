<?php
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM perusahaan WHERE id_perusahaan='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama   = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['no_telp'];

    mysqli_query($conn, "
        UPDATE perusahaan SET
        nama_perusahaan = '$nama',
        alamat = '$alamat',
        no_telp = '$telp'
        WHERE id_perusahaan = '$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php?page=perusahaan';</script>";
    exit;
}
?>

<h3>Edit Data Perusahaan</h3>
<form method="POST">
<table>
<tr>
    <td>Nama Perusahaan</td>
    <td><input type="text" name="nama_perusahaan" value="<?php echo $d['nama_perusahaan']; ?>" required></td>
</tr>
<tr>
    <td>Alamat</td>
    <td><textarea name="alamat" required><?php echo $d['alamat']; ?></textarea></td>
</tr>
<tr>
    <td>No Telp</td>
    <td><input type="text" name="no_telp" value="<?php echo $d['no_telp']; ?>" required></td>
</tr>
<tr>
    <td></td>
    <td><button name="update">Update</button></td>
</tr>
</table>
</form>