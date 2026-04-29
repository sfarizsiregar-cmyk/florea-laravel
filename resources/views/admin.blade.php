<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand {
            color: #ff6f91 !important;
            font-weight: bold;
        }

        .btn-add {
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

<a href="/" class="me-3 text-dark text-decoration-none">
Home
</a>

<a href="/dashboard" class="me-3 text-dark text-decoration-none">
User Dashboard
</a>

</div>

</nav>

<!-- ADMIN CONTENT -->
<div class="container py-5">

<h3 class="mb-4">
Dashboard Admin
</h3>

<a href="tambah-produk" class="btn btn-add mb-3">
+ Tambah Produk
</a>

<table class="table table-bordered">

<thead>

<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<tr>
<td>1</td>
<td>Sunshine Bouquet</td>
<td>Rp 250.000</td>
<td>

<a href="/edit-produk" class="btn btn-warning btn-sm">
Edit
</a>

<button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus produk ini?')">
Hapus
</button>

</td>
</tr>

<tr>
<td>2</td>
<td>Blush Romance</td>
<td>Rp 300.000</td>
<td>

<button class="btn btn-warning btn-sm">
Edit
</button>

<button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus produk ini?')">
Hapus
</button>

</td>
</tr>

</tbody>

</table>

</div>

</body>
</html>