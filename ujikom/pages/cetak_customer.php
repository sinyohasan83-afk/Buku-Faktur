<!DOCTYPE html>
<html>
<head>
<title>Cetak Data Customer</title>
<style>
    body { font-family: Arial; margin: 30px; }
    h2 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    th { background: #f2f2f2; }
    .tombol-cetak { text-align: center; margin-bottom: 20px; }
    .tombol-cetak button { padding: 8px 20px; cursor: pointer; }
    @media print {
        .tombol-cetak { display: none; }
    }
</style>
</head>
<body>

<div class="tombol-cetak">
    <button onclick="window.print()">🖨️ Cetak</button>
    <button onclick="window.close()">✖ Tutup</button>
</div>

<h2>Data Customer</h2>
<p style="text-align:center;">Tanggal cetak: <?php echo date('d-m-Y'); ?></p>

<table>
<tr>
    <th>No</th>
    <th>ID</th>
    <th>Nama Customer</th>
    <th>Perusahaan</th>
    <th>Alamat</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM customer");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $d['id_customer']; ?></td>
    <td><?php echo $d['nama_customer']; ?></td>
    <td><?php echo $d['perusahaan_cust']; ?></td>
    <td><?php echo $d['alamat']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>