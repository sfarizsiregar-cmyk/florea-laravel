<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .btn-update {
            background-color: #ff6f91;
            color: white;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

<a class="navbar-brand">
Flórea Admin
</a>

<div class="ms-auto">

<a href="/admin" class="text-dark text-decoration-none">
Kembali ke Admin
</a>

</div>

</nav>

<!-- FORM EDIT -->
<div class="container py-5">

<h3 class="mb-4">
Edit Produk
</h3>

<form>

<div class="mb-3">

<label>Nama Produk</label>

<input type="text"
class="form-control"
value="Sunshine Bouquet">

</div>

<div class="mb-3">

<label>Harga</label>

<input type="text"
class="form-control"
value="250000">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea class="form-control"
rows="3">
Bouquet bunga cerah untuk hadiah spesial
</textarea>

</div>

<div class="mb-3">

<label>Gambar Produk</label>

<input type="file"
class="form-control">

</div>

<button class="btn btn-update">
Update Produk
</button>

</form>

</div>

</body>
</html>