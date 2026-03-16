<?php
if(isset($_POST['simpan'])){
    $nama       = $_POST['nama_customer'];
    $perusahaan = $_POST['perusahaan_cust'];
    $alamat     = $_POST['alamat'];

    $query = mysqli_query($conn, "INSERT INTO customer (nama_customer, perusahaan_cust, alamat) VALUES ('$nama', '$perusahaan', '$alamat')");

    if($query){
        echo "<script>alert('Data berhasil disimpan'); window.location='index.php?page=customer';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}

$perusahaans = mysqli_query($conn, "SELECT * FROM perusahaan");
?>

<h3>Tambah Data Customer</h3>
<form method="POST">
<table>
<tr>
    <td>Nama Customer</td>
    <td><input type="text" name="nama_customer" required></td>
</tr>
<tr>
    <td>Perusahaan</td>
    <td>
        <select name="perusahaan_cust" required>
            <option value="">-- Pilih Perusahaan --</option>
            <?php while($p = mysqli_fetch_array($perusahaans)){ ?>
            <option value="<?= $p['nama_perusahaan']; ?>"><?= $p['nama_perusahaan']; ?></option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Alamat</td>
    <td><textarea name="alamat" required></textarea></td>
</tr>
<tr>
    <td></td>
    <td><button type="submit" name="simpan">Simpan</button></td>
</tr>
</table>
</form>