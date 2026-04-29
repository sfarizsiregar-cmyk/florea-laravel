<!DOCTYPE html>
<html>
<head>
    <title>Login Flórea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffe6ea;
        }

        .login-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
        }

        .btn-login {
            background-color: #ff6f91;
            color: white;
        }
    </style>

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-md-4">

<div class="login-box shadow">

<h3 class="text-center mb-4">
Login Flórea
</h3>

<form>

<div class="mb-3">

<label>Email</label>

<input type="email"
class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
class="form-control">

</div>

<a href="/dashboard" class="btn btn-login w-100">
Login
</a>

<p class="text-center mt-3">
Belum punya akun?
<a href="/register">Register</a>
</p>
</p>

</form>

</div>

</div>

</div>

</div>

</body>
</html>