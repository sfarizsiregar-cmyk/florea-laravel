<!DOCTYPE html>
<html>
<head>
    <title>Flórea</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .hero {
            background-color: #ffe6ea;
            padding: 60px 0;
        }

        .btn-pink {
            background-color: #ff6f91;
            color: white;
        }

        .product-card img {
            height: 200px;
            object-fit: cover;
        }
    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light px-4">

    <a class="navbar-brand fw-bold text-danger">
        Flórea
    </a>

    <div class="collapse navbar-collapse">

        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link">Produk</a>
            </li>

            <li class="nav-item">
                <a class="nav-link">Tentang Kami</a>
            </li>

            <li class="nav-item">
                <a class="btn btn-pink ms-2">
                    Login
                </a>
            </li>

        </ul>

    </div>

</nav>

<!-- Hero Section -->
<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1 class="fw-bold">
Every Bouquet Carries a Wish
</h1>

<p>
Flórea menyediakan bouquet bunga terbaik
untuk setiap momen spesial Anda.
</p>

<button class="btn btn-pink">
Shop Now
</button>

</div>

<div class="col-md-6">

<img src="https://i.imgur.com/8Km9tLL.png"
class="img-fluid">

</div>

</div>

</div>

</section>

<!-- Produk Populer -->
<section class="py-5">

<div class="container">

<h3 class="text-center mb-4">
Produk Populer
</h3>

<div class="row">

<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png"
class="card-img-top">

<div class="card-body text-center">

<h5>Sunshine Bouquet</h5>

<p>Rp 250.000</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png"
class="card-img-top">

<div class="card-body text-center">

<h5>Blush Romance</h5>

<p>Rp 300.000</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png"
class="card-img-top">

<div class="card-body text-center">

<h5>Pure Love</h5>

<p>Rp 350.000</p>

</div>

</div>

</div>

</div>

</div>

</section>

</body>
</html>