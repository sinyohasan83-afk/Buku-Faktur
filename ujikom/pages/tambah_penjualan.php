<?php
if(isset($_POST['simpan'])){
    $id_customer  = $_POST['id_customer'];
    $id_perusahaan= $_POST['id_perusahaan'];
    $tgl_faktur   = $_POST['tgl_faktur'];
    $due_date     = $_POST['due_date'];
    $metode_bayar = $_POST['metode_bayar'];
    $ppn          = $_POST['ppn'] ? $_POST['ppn'] : 0;
    $dp           = $_POST['dp'] ? $_POST['dp'] : 0;
    $user         = $_POST['user'];
    $grand_total  = 0;

    mysqli_query($conn, "INSERT INTO penjualan (id_customer, id_perusahaan, tgl_faktur, due_date, metode_bayar, ppn, dp, user, grand_total) 
                         VALUES ('$id_customer', '$id_perusahaan', '$tgl_faktur', '$due_date', '$metode_bayar', '$ppn', '$dp', '$user', '0')");
    $no_faktur = mysqli_insert_id($conn);

    // ✅ FIX #1: Nama key sesuai name="produk_id[]" di form
    $produk_list = $_POST['produk_id'];
    $qty_list    = $_POST['qty'];

    foreach($produk_list as $i => $no_produk){
        if($no_produk == "") continue;
        $qty      = (int)$qty_list[$i];
        $no_produk_safe = mysqli_real_escape_string($conn, $no_produk);
        $p        = mysqli_fetch_array(mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk='$no_produk_safe'"));
        $harga    = $p['harga'];
        $subtotal = $harga * $qty;
        $grand_total += $subtotal;

        mysqli_query($conn, "INSERT INTO detail_penjualan (no_faktur, no_produk, qty, harga, subtotal) 
                             VALUES ('$no_faktur', '$no_produk_safe', '$qty', '$harga', '$subtotal')");
    }

    $total_akhir = $grand_total + $ppn - $dp;
    mysqli_query($conn, "UPDATE penjualan SET grand_total='$total_akhir' WHERE no_faktur='$no_faktur'");

    echo "<script>alert('Data berhasil disimpan'); window.location='index.php?page=penjualan';</script>";
    exit;
}

$customers   = mysqli_query($conn, "SELECT * FROM customer");
$perusahaans = mysqli_query($conn, "SELECT * FROM perusahaan");
$produks     = mysqli_query($conn, "SELECT * FROM produk");
$produk_arr  = [];
while($p = mysqli_fetch_array($produks)){
    $produk_arr[] = $p;
}

// ✅ FIX #2: Siapkan JSON produk untuk JavaScript
$produk_json = json_encode(array_map(fn($p) => [
    'id'    => $p['id_produk'],
    'nama'  => $p['nama_produk'],
    'harga' => $p['harga'],
    'stok'  => $p['stock']
], $produk_arr));
?>

<h3>Tambah Data Penjualan</h3>
<form method="POST">
<table>
<tr>
    <td>Customer</td>
    <td>
        <select name="id_customer" required>
            <option value="">-- Pilih Customer --</option>
            <?php while($c = mysqli_fetch_array($customers)){ ?>
            <option value="<?= $c['id_customer']; ?>"><?= $c['nama_customer']; ?></option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Perusahaan</td>
    <td>
        <select name="id_perusahaan" required>
            <option value="">-- Pilih Perusahaan --</option>
            <?php while($pr = mysqli_fetch_array($perusahaans)){ ?>
            <option value="<?= $pr['id_perusahaan']; ?>"><?= $pr['nama_perusahaan']; ?></option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Tanggal Faktur</td>
    <td><input type="date" name="tgl_faktur" value="<?= date('Y-m-d'); ?>" required></td>
</tr>
<tr>
    <td>Due Date</td>
    <td><input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required></td>
</tr>
<tr>
    <td>Metode Bayar</td>
    <td>
        <select name="metode_bayar" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Cash">Cash</option>
            <option value="Transfer">Transfer</option>
            <option value="Kredit">Kredit</option>
        </select>
    </td>
</tr>
<tr>
    <td>PPN (Rp)</td>
    <td><input type="number" name="ppn" value="0" min="0" oninput="hitungGrandTotal()"></td>
</tr>
<tr>
    <td>DP (Rp)</td>
    <td><input type="number" name="dp" value="0" min="0" oninput="hitungGrandTotal()"></td>
</tr>
<tr>
    <td>User/Sales</td>
    <td><input type="text" name="user" required></td>
</tr>
</table>

<br>
<h4>Detail Produk</h4>
<table border="1" cellpadding="8" id="tabel_produk">
<thead>
<tr>
    <th>Produk</th>
    <th>Harga Satuan</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th><button type="button" onclick="tambahBaris()">+ Tambah Baris</button></th>
</tr>
</thead>
<tbody id="tbody_produk">
<!-- ✅ FIX #3: Baris awal kosong, diisi via JS agar konsisten -->
</tbody>
</table>

<br>
<table>
<tr><td>Subtotal Produk</td><td>: Rp <span id="subtotal_produk">0</span></td></tr>
<tr><td>PPN</td><td>: Rp <span id="info_ppn">0</span></td></tr>
<tr><td>DP</td><td>: Rp <span id="info_dp">0</span></td></tr>
<tr><td><b>Grand Total</b></td><td>: <b>Rp <span id="grand_total">0</span></b></td></tr>
</table>

<br>
<button type="submit" name="simpan">Simpan Penjualan</button>
</form>

<script>
// ✅ FIX #4: Data produk dari PHP, tidak bergantung clone DOM
const dataProduk = <?= $produk_json ?>;

function formatRupiah(angka){
    return parseInt(angka || 0).toLocaleString('id-ID');
}

// Buat <select> produk secara programatik
function buatSelectProduk(selectedId = ''){
    let html = `<select name="produk_id[]" onchange="isiHarga(this)" required>
        <option value="">-- Pilih Produk --</option>`;
    dataProduk.forEach(p => {
        const sel = (p.id == selectedId) ? 'selected' : '';
        html += `<option value="${p.id}" data-harga="${p.harga}" ${sel}>
                    ${p.nama} (Stok: ${p.stok})
                 </option>`;
    });
    html += `</select>`;
    return html;
}

// ✅ FIX #5: tambahBaris() membuat baris baru dari nol, bukan clone
function tambahBaris(){
    const tbody = document.getElementById('tbody_produk');
    const tr = document.createElement('tr');
    tr.dataset.harga    = 0;
    tr.dataset.subtotal = 0;
    tr.innerHTML = `
        <td>${buatSelectProduk()}</td>
        <td><input type="text" name="harga_tampil[]" readonly placeholder="Rp 0" style="width:110px"></td>
        <td><input type="number" name="qty[]" min="1" value="1" oninput="hitungSubtotal(this)" style="width:60px"></td>
        <td><input type="text" name="subtotal_tampil[]" readonly placeholder="Rp 0" style="width:130px"></td>
        <td><button type="button" onclick="hapusBaris(this)">Hapus</button></td>
    `;
    tbody.appendChild(tr);
}

function isiHarga(select){
    const row = select.closest('tr');
    const opt = select.options[select.selectedIndex];
    const harga = opt.dataset.harga || 0;
    row.querySelector('input[name="harga_tampil[]"]').value = 'Rp ' + formatRupiah(harga);
    row.dataset.harga = harga;
    // Reset qty ke 1 saat ganti produk
    const qtyInput = row.querySelector('input[name="qty[]"]');
    qtyInput.value = 1;
    hitungSubtotal(qtyInput);
}

function hitungSubtotal(qtyInput){
    const row = qtyInput.closest('tr');
    const harga = row.dataset.harga || 0;
    const qty   = qtyInput.value || 0;
    const sub   = harga * qty;
    row.querySelector('input[name="subtotal_tampil[]"]').value = 'Rp ' + formatRupiah(sub);
    row.dataset.subtotal = sub;
    hitungGrandTotal();
}

function hitungGrandTotal(){
    let subtotalProduk = 0;
    document.querySelectorAll('#tbody_produk tr').forEach(row => {
        subtotalProduk += parseInt(row.dataset.subtotal) || 0;
    });
    const ppn = parseInt(document.querySelector('input[name="ppn"]').value) || 0;
    const dp  = parseInt(document.querySelector('input[name="dp"]').value)  || 0;
    const grand = subtotalProduk + ppn - dp;

    document.getElementById('subtotal_produk').innerText = formatRupiah(subtotalProduk);
    document.getElementById('info_ppn').innerText        = formatRupiah(ppn);
    document.getElementById('info_dp').innerText         = formatRupiah(dp);
    document.getElementById('grand_total').innerText     = formatRupiah(grand);
}

function hapusBaris(btn){
    const tbody = document.getElementById('tbody_produk');
    if(tbody.rows.length <= 1) return alert('Minimal 1 produk!');
    btn.closest('tr').remove();
    hitungGrandTotal();
}

// Inisialisasi 1 baris saat halaman load
tambahBaris();
</script>