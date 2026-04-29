<!DOCTYPE html>
<html>
<head>
    <title>Checkout Flórea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .btn-order {
            background-color: #ff6f91;
            color: white;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

<a class="navbar-brand">
Flórea
</a>

<div class="ms-auto">

<a href="/cart" class="me-3 text-dark text-decoration-none">
Keranjang
</a>

<a href="/dashboard" class="me-3 text-dark text-decoration-none">
Dashboard
</a>

</div>

</nav>

<!-- CHECKOUT -->
<div class="container py-5">

<h3 class="mb-4">
Checkout Pesanan
</h3>

<div class="row">

<!-- FORM -->
<div class="col-md-6">

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea class="form-control"></textarea>
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" class="form-control">
</div>

<div class="mb-3">
<label>Metode Pembayaran</label>

<select class="form-control">

<option>Transfer Bank</option>
<option>E-Wallet</option>
<option>COD</option>

</select>

</div>

</div>

<!-- RINGKASAN -->
<div class="col-md-6">

<div class="card p-3 shadow">

<h5>Ringkasan Pesanan</h5>

<p>Sunshine Bouquet</p>

<p>Total: Rp 250.000</p>

<a href="/orders" class="btn btn-order w-100">
Buat Pesanan
</a>

</div>

</div>

</div>

</div>

</body>
</html>