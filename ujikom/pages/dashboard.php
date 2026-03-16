<div class="container">

<h3>Dashboard</h3>

<div class="row">

<div class="col-md-3">
<div class="card bg-primary text-white">
<div class="card-body">
<h4>Produk</h4>

<?php
$q=mysqli_query($conn,"SELECT * FROM produk");
echo mysqli_num_rows($q);
?>

</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white">
<div class="card-body">
<h4>Customer</h4>

<?php
$q=mysqli_query($conn,"SELECT * FROM customer");
echo mysqli_num_rows($q);
?>

</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-white">
<div class="card-body">
<h4>Penjualan</h4>

<?php
$q=mysqli_query($conn,"SELECT * FROM faktur");
echo mysqli_num_rows($q);
?>

</div>
</div>
</div>

</div>

</div>