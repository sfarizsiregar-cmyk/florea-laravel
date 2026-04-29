<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Flórea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .btn-checkout {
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

<a href="/dashboard" class="me-3 text-dark text-decoration-none">
Dashboard
</a>

<a href="/produk" class="me-3 text-dark text-decoration-none">
Produk
</a>

</div>

</nav>

<!-- KERANJANG -->
<div class="container py-5">

<h3 class="mb-4">
Keranjang Belanja
</h3>

<table class="table table-bordered">

<thead>

<tr>
<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Total</th>
</tr>

</thead>

<tbody>

<tr>
<td>Sunshine Bouquet</td>
<td>Rp 250.000</td>
<td>1</td>
<td>Rp 250.000</td>
</tr>

</tbody>

</table>

<div class="text-end">

<h4>Total: Rp 250.000</h4>

<a href="/checkout" class="btn btn-checkout">
Checkout
</a>

</div>

</div>

</body>
</html>