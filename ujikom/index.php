<?php
include "config.php";
$page = isset($_GET['page']) ? $_GET['page'] : "home";
?>

<!DOCTYPE html>
<html>
<head>
<title>Sistem Faktur Penjualan</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f0f2f5;
    color: #333;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #1a73e8, #0d47a1);
    color: white;
    padding: 18px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.header h1 {
    font-size: 22px;
    letter-spacing: 1px;
}

.header span {
    font-size: 13px;
    opacity: 0.85;
}

/* NAVIGATION */
.nav {
    background: #1558c0;
    padding: 0 30px;
    display: flex;
    gap: 5px;
}

.nav a {
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    padding: 12px 18px;
    font-size: 14px;
    display: inline-block;
    transition: all 0.2s;
    border-bottom: 3px solid transparent;
}

.nav a:hover {
    color: white;
    background: rgba(255,255,255,0.1);
    border-bottom: 3px solid #fff;
}

/* LAYOUT */
.container {
    display: flex;
    min-height: calc(100vh - 140px);
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    background: #fff;
    padding: 20px 0;
    box-shadow: 2px 0 5px rgba(0,0,0,0.05);
}

.sidebar h3 {
    padding: 10px 20px 15px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #999;
    border-bottom: 1px solid #f0f0f0;
    margin-bottom: 8px;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 20px;
    color: #555;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}

.sidebar ul li a:hover {
    background: #e8f0fe;
    color: #1a73e8;
    border-left: 3px solid #1a73e8;
}

.sidebar ul li a .icon {
    font-size: 16px;
    width: 20px;
    text-align: center;
}

/* CONTENT */
.content {
    flex: 1;
    padding: 25px 30px;
}

/* CARD */
.card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}

/* TABLES */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

table th {
    background: #1a73e8;
    color: white;
    padding: 11px 14px;
    text-align: left;
    font-weight: 500;
}

table td {
    padding: 10px 14px;
    border-bottom: 1px solid #f0f0f0;
}

table tr:hover td {
    background: #f8f9ff;
}

/* BUTTONS/LINKS */
a.btn {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 5px;
    font-size: 12px;
    text-decoration: none;
    margin-right: 4px;
    transition: opacity 0.2s;
}

a.btn:hover { opacity: 0.85; }
a.btn-primary { background: #1a73e8; color: white; }
a.btn-warning { background: #f9a825; color: white; }
a.btn-danger  { background: #e53935; color: white; }
a.btn-success { background: #43a047; color: white; }
a.btn-info    { background: #00acc1; color: white; }

/* FORM */
input[type=text], input[type=number], input[type=date],
select, textarea {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    width: 100%;
    transition: border 0.2s;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #1a73e8;
    box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
}

button[type=submit], button[name=simpan],
button[name=update], button[name=tambah] {
    background: #1a73e8;
    color: white;
    border: none;
    padding: 9px 22px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s;
}

button[type=submit]:hover, button[name=simpan]:hover,
button[name=update]:hover {
    background: #1558c0;
}

/* PAGE TITLE */
.page-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 18px;
    color: #1a1a2e;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-title::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 22px;
    background: #1a73e8;
    border-radius: 2px;
}

/* ADD BUTTON */
.add-btn {
    display: inline-block;
    margin-bottom: 16px;
    padding: 8px 18px;
    background: #1a73e8;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s;
}

.add-btn:hover { background: #1558c0; }

/* DASHBOARD CARDS */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.dash-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}

.dash-card .icon-box {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.dash-card .info h4 { font-size: 22px; font-weight: 700; }
.dash-card .info p  { font-size: 13px; color: #888; }

/* FOOTER */
.footer {
    background: #1a1a2e;
    color: rgba(255,255,255,0.6);
    text-align: center;
    padding: 14px;
    font-size: 13px;
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>📋 Sistem Faktur Penjualan</h1>
    <span><?php echo date('l, d F Y'); ?></span>
</div>

<!-- NAVIGATION -->
<div class="nav">
    <a href="index.php">🏠 Home</a>
    <a href="index.php?page=perusahaan">🏢 Perusahaan</a>
    <a href="index.php?page=customer">👥 Customer</a>
    <a href="index.php?page=produk">📦 Produk</a>
    <a href="index.php?page=penjualan">🧾 Data Penjualan</a>
</div>

<!-- CONTAINER -->
<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>Main Menu</h3>
        <ul>
            <li><a href="index.php"><span class="icon">🏠</span> Dashboard</a></li>
            <li><a href="index.php?page=perusahaan"><span class="icon">🏢</span> Data Perusahaan</a></li>
            <li><a href="index.php?page=customer"><span class="icon">👥</span> Data Customer</a></li>
            <li><a href="index.php?page=produk"><span class="icon">📦</span> Data Produk</a></li>
            <li><a href="index.php?page=penjualan"><span class="icon">🧾</span> Data Penjualan</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
    <div class="card">
    <?php

    if($page=="perusahaan")        { include "pages/perusahaan.php"; }
    elseif($page=="customer")      { include "pages/customer.php"; }
    elseif($page=="produk")        { include "pages/produk.php"; }
    elseif($page=="penjualan")     { include "pages/penjualan.php"; }
    elseif($page=="laporan")       { include "pages/laporan.php"; }

    elseif($page=="tambah_perusahaan") { include "pages/tambah_perusahaan.php"; }
    elseif($page=="tambah_customer")   { include "pages/tambah_customer.php"; }
    elseif($page=="tambah_produk")     { include "pages/tambah_produk.php"; }
    elseif($page=="tambah_penjualan")  { include "pages/tambah_penjualan.php"; }

    elseif($page=="edit_perusahaan")   { include "pages/edit_perusahaan.php"; }
    elseif($page=="edit_customer")     { include "pages/edit_customer.php"; }
    elseif($page=="edit_produk")       { include "pages/edit_produk.php"; }
    elseif($page=="edit_penjualan")    { include "pages/edit_penjualan.php"; }

    elseif($page=="hapus_produk")      { include "pages/hapus_produk.php"; }
    elseif($page=="hapus_customer")    { include "pages/hapus_customer.php"; }
    elseif($page=="hapus_perusahaan")  { include "pages/hapus_perusahaan.php"; }
    elseif($page=="hapus_penjualan")   { include "pages/hapus_penjualan.php"; }

    elseif($page=="cetak_customer")    { include "pages/cetak_customer.php"; }
    elseif($page=="detail_penjualan")  { include "pages/detail_penjualan.php"; }

    else {
        // DASHBOARD
        $jml_customer   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customer"))[0];
        $jml_produk     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM produk"))[0];
        $jml_penjualan  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM penjualan"))[0];
        $total_omzet    = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(grand_total) FROM penjualan"))[0];
    ?>

    <div class="page-title">Dashboard</div>

    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="icon-box" style="background:#e8f0fe">👥</div>
            <div class="info">
                <h4><?= $jml_customer; ?></h4>
                <p>Total Customer</p>
            </div>
        </div>
        <div class="dash-card">
            <div class="icon-box" style="background:#e6f4ea">📦</div>
            <div class="info">
                <h4><?= $jml_produk; ?></h4>
                <p>Total Produk</p>
            </div>
        </div>
        <div class="dash-card">
            <div class="icon-box" style="background:#fce8e6">🧾</div>
            <div class="info">
                <h4><?= $jml_penjualan; ?></h4>
                <p>Total Faktur</p>
            </div>
        </div>
        <div class="dash-card">
            <div class="icon-box" style="background:#fff8e1">💰</div>
            <div class="info">
                <h4>Rp <?= number_format($total_omzet, 0, ',', '.'); ?></h4>
                <p>Total Omzet</p>
            </div>
        </div>
    </div>

    <?php } ?>

    </div>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    Copyright &copy; 2026 Sistem Faktur Nurhasan
</div>

</body>
</html>