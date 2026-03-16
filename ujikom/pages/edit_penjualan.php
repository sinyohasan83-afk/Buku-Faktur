<?php
$id = $_GET['id'];

$faktur = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM penjualan WHERE no_faktur='$id'"));

if(isset($_POST['update'])){
    $id_customer   = $_POST['id_customer'];
    $id_perusahaan = $_POST['id_perusahaan'];
    $tgl_faktur    = $_POST['tgl_faktur'];
    $due_date      = $_POST['due_date'];
    $metode_bayar  = $_POST['metode_bayar'];
    $ppn           = $_POST['ppn'];
    $dp            = $_POST['dp'];
    $user          = $_POST['user'];

    mysqli_query($conn, "
        UPDATE penjualan SET
        id_customer   = '$id_customer',
        id_perusahaan = '$id_perusahaan',
        tgl_faktur    = '$tgl_faktur',
        due_date      = '$due_date',
        metode_bayar  = '$metode_bayar',
        ppn           = '$ppn',
        dp            = '$dp',
        user          = '$user'
        WHERE no_faktur = '$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php?page=penjualan';</script>";
    exit;
}

$customers   = mysqli_query($conn, "SELECT * FROM customer");
$perusahaans = mysqli_query($conn, "SELECT * FROM perusahaan");
?>

<h3>Edit Data Penjualan</h3>
<form method="POST">
<table>
<tr>
    <td>Customer</td>
    <td>
        <select name="id_customer" required>
            <?php while($c = mysqli_fetch_array($customers)){ ?>
            <option value="<?= $c['id_customer']; ?>" <?= ($c['id_customer'] == $faktur['id_customer']) ? 'selected' : ''; ?>>
                <?= $c['nama_customer']; ?>
            </option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Perusahaan</td>
    <td>
        <select name="id_perusahaan" required>
            <?php while($pr = mysqli_fetch_array($perusahaans)){ ?>
            <option value="<?= $pr['id_perusahaan']; ?>" <?= ($pr['id_perusahaan'] == $faktur['id_perusahaan']) ? 'selected' : ''; ?>>
                <?= $pr['nama_perusahaan']; ?>
            </option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Tanggal Faktur</td>
    <td><input type="date" name="tgl_faktur" value="<?= $faktur['tgl_faktur']; ?>" required></td>
</tr>
<tr>
    <td>Due Date</td>
    <td><input type="date" name="due_date" value="<?= $faktur['due_date']; ?>" required></td>
</tr>
<tr>
    <td>Metode Bayar</td>
    <td>
        <select name="metode_bayar" required>
            <option value="Cash" <?= ($faktur['metode_bayar'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
            <option value="Transfer" <?= ($faktur['metode_bayar'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
            <option value="Kredit" <?= ($faktur['metode_bayar'] == 'Kredit') ? 'selected' : ''; ?>>Kredit</option>
        </select>
    </td>
</tr>
<tr>
    <td>PPN (Rp)</td>
    <td><input type="number" name="ppn" value="<?= $faktur['ppn']; ?>" min="0"></td>
</tr>
<tr>
    <td>DP (Rp)</td>
    <td><input type="number" name="dp" value="<?= $faktur['dp']; ?>" min="0"></td>
</tr>
<tr>
    <td>User/Sales</td>
    <td><input type="text" name="user" value="<?= $faktur['user']; ?>" required></td>
</tr>
<tr>
    <td></td>
    <td><button name="update">Update</button></td>
</tr>
</table>
</form>