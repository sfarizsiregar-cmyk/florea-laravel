<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .btn-save {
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

<!-- FORM -->
<div class="container py-5">

<h3 class="mb-4">
Tambah Produk
</h3>

<form>

<div class="mb-3">

<label>Nama Produk</label>

<input type="text"
class="form-control"
placeholder="Masukkan nama produk">

</div>

<div class="mb-3">

<label>Harga</label>

<input type="text"
class="form-control"
placeholder="Masukkan harga">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea class="form-control"
rows="3"></textarea>

</div>

<div class="mb-3">

<label>Gambar Produk</label>

<input type="file"
class="form-control">

</div>

<button class="btn btn-save">
Simpan Produk
</button>

</form>

</div>

</body>
</html>