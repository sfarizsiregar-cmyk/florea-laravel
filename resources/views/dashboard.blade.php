<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Flórea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .card-box {
            border-radius: 10px;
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

<a href="/" class="me-3 text-dark text-decoration-none">
Home
</a>

<a href="/produk" class="me-3 text-dark text-decoration-none">
Produk
</a>

<a href="/login" class="btn btn-danger">
Logout
</a>

</div>

</nav>

<!-- DASHBOARD -->
<div class="container py-5">

<h3 class="mb-4">
Dashboard User
</h3>

<div class="row">

<div class="col-md-4">

<div class="card card-box shadow p-3 text-center">

<h5>Total Pesanan</h5>

<h2>0</h2>

</div>

</div>

<div class="col-md-4">

<div class="card card-box shadow p-3 text-center">

<h5>Status Pesanan</h5>

<p>Belum ada pesanan</p>

</div>

</div>

<div class="col-md-4">

<div class="card card-box shadow p-3 text-center">

<h5>Belanja Lagi</h5>

<a href="/produk" class="btn btn-primary">
Lihat Produk
</a>

</div>

</div>

</div>

</div>

</body>
</html>