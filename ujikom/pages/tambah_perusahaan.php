<?php
if(isset($_POST['simpan'])){
    $nama   = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['no_telp'];

    $query = mysqli_query($conn, "INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp) VALUES ('$nama', '$alamat', '$telp')");

    if($query){
        echo "<script>alert('Data berhasil disimpan'); window.location='index.php?page=perusahaan';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<h3>Tambah Data Perusahaan</h3>
<form method="POST">
<table>
<tr>
    <td>Nama Perusahaan</td>
    <td><input type="text" name="nama_perusahaan" required></td>
</tr>
<tr>
    <td>Alamat</td>
    <td><textarea name="alamat" required></textarea></td>
</tr>
<tr>
    <td>No Telp</td>
    <td><input type="text" name="no_telp" required></td>
</tr>
<tr>
    <td></td>
    <td><button type="submit" name="simpan">Simpan</button></td>
</tr>
</table>
</form>