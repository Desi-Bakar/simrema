<!DOCTYPE html>
<html>
<head>

<title>SIMREMA - Sistem Rekap Materi</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f3f5fa;
font-family:Segoe UI;
}

/* HEADER */

.header{
background:white;
padding:15px 50px;
display:flex;
align-items:center;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* LOGO */

.logo{
height:70px;
}

/* HERO */

.hero{
padding:80px 0;
}

.hero-title{
font-size:50px;
font-weight:700;
color:#111;
}

.hero-text{
color:#777;
margin-top:20px;
margin-bottom:30px;
}

/* BUTTON */

.btn-login{
background:#5b6cff;
color:white;
padding:10px 30px;
border-radius:6px;
}

.btn-daftar{
background:#3bb273;
color:white;
padding:10px 30px;
border-radius:6px;
margin-left:10px;
}

/* FOOTER */

.footer{
text-align:center;
margin-top:80px;
color:#888;
font-size:13px;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

<img src="assets/logo.png" height="40">

</div>


<!-- HERO -->

<div class="container hero">

<div class="row align-items-center">

<!-- TEXT -->

<div class="col-md-6">

<h1 class="hero-title">
Aplikasi Rekap <br>
Materi Ajar Dosen
</h1>

<p class="hero-text">
Kelola materi perkuliahan secara digital & rapi
</p>

<a href="auth/login.php" class="btn btn-login">
Login
</a>

<a href="auth/register.php" class="btn btn-daftar">
Daftar
</a>

</div>


<!-- IMAGE -->

<div class="col-md-6 text-center">

<img src="assets/hero.png" width="620">

</div>

</div>

</div>


<!-- FOOTER -->

<div class="footer">

©2025 | Aplikasi Rekap Materi Mengajar Dosen

</div>

</body>
</html>
```
