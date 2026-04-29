<!DOCTYPE html>
<html>
<head>
    <title>Flórea</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
            font-size: 24px;
        }

        .btn-login {
            background-color: #ff6f91;
            color: white;
            border-radius: 8px;
            padding: 6px 15px;
        }

        /* Hero */
        .hero {
            background-color: #ffe6ea;
            padding: 70px 0;
        }

        .hero h1 {
            font-weight: bold;
        }

        .btn-shop {
            background-color: #ff6f91;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
        }

        /* Produk */
        .product-card img {
            height: 220px;
            object-fit: cover;
        }

        .product-title {
            font-weight: bold;
        }

        .footer {
            background-color: #ffe6ea;
            padding: 15px;
            font-size: 14px;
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

        <<a href="/produk" class="me-3 text-dark text-decoration-none">
Produk
</a>
        </a>

        <a class="me-3 text-dark text-decoration-none">
            Produk
        </a>

        <a class="me-3 text-dark text-decoration-none">
            <a href="/tentang" class="me-3 text-dark text-decoration-none">
Tentang Kami
</a>
        </a>

        <a href="/login" class="btn btn-login">
            Login
        </a>

    </div>

</nav>

<!-- HERO -->
<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1>
Every Bouquet <br>
Carries a Wish
</h1>

<p>
Flórea menyediakan bouquet bunga terbaik
untuk setiap momen spesial Anda.
</p>

<a href="/produk" class="btn btn-shop">
Shop Now
</a>

</div>

<div class="col-md-6 text-center">

<img src="https://i.imgur.com/8Km9tLL.png"
width="300">

</div>

</div>

</div>

</section>

<!-- PRODUK POPULER -->
<section class="py-5">

<div class="container">

<h4 class="text-center mb-4">
Produk Populer
</h4>

<div class="row text-center">

<!-- Produk 1 -->
<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png">

<div class="card-body">

<p class="product-title">
Sunshine Bouquet
</p>

<p>
Rp 250.000
</p>

</div>

</div>

</div>

<!-- Produk 2 -->
<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png">

<div class="card-body">

<p class="product-title">
Blush Romance
</p>

<p>
Rp 300.000
</p>

</div>

</div>

</div>

<!-- Produk 3 -->
<div class="col-md-4">

<div class="card product-card">

<img src="https://i.imgur.com/eTmWoAN.png">

<div class="card-body">

<p class="product-title">
Pure Love
</p>

<p>
Rp 350.000
</p>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- FOOTER -->
<div class="footer text-center">

📍 Jl. Bunga No.123, Jakarta  
📞 0812-3456-7890  
🌐 florea.id  

</div>

</body>
</html>