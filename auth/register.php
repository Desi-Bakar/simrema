<!DOCTYPE html>
<html>
<head>

<title>Daftar Akun - SIMREMA</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6fb;
font-family:Segoe UI;
}

/* HEADER */

.header{
background:white;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* CARD */

.register-card{
background:white;
padding:50px;
border-radius:12px;
box-shadow:0 4px 25px rgba(0,0,0,0.08);
}

/* TITLE */

.register-title{
font-size:30px;
font-weight:700;
margin-bottom:25px;
}

/* INPUT */

.form-control{
margin-bottom:15px;
padding:10px;
}

/* BUTTON */

.btn-daftar{
background:#5b6cff;
color:white;
width:100%;
padding:10px;
border:none;
}

.btn-daftar:hover{
background:#4a59e0;
}

/* LOGIN TEXT */

.login-text{
font-size:13px;
margin-top:10px;
}

/* IMAGE */

.image-area{
display:flex;
align-items:center;
justify-content:center;
height:100%;
}

.illustration{
width:90%;
max-width:420px;
}

/* FOOTER */

.footer{
text-align:center;
margin-top:25px;
font-size:12px;
color:#777;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

<img src="../assets/logo.png" height="35">

<a href="login.php" class="btn btn-primary">
Login
</a>

</div>


<!-- REGISTER CARD -->

<div class="container" style="margin-top:80px">

<div class="row justify-content-center">

<div class="col-md-10">

<div class="register-card">

<div class="row align-items-center">

<!-- FORM -->

<div class="col-md-6">

<div class="register-title">
Daftar Akun
</div>

<form>

<label>Nama Lengkap</label>
<input type="text" class="form-control" placeholder="Nama Lengkap">

<label>Email</label>
<input type="email" class="form-control" placeholder="Email">

<label>NIDN</label>
<input type="text" class="form-control" placeholder="NIDN">

<label>Password</label>
<input type="password" class="form-control" placeholder="Password">

<button class="btn btn-daftar">
Daftar
</button>

<div class="login-text">
Sudah punya akun? <a href="login.php">Login</a>
</div>

</form>

</div>


<!-- IMAGE -->

<div class="col-md-6">

<div class="image-area">

<img src="../assets/register.png" class="illustration">

</div>

</div>

</div>

</div>

</div>

</div>

</div>


<!-- FOOTER -->

<div class="footer">

©2025 | Aplikasi Rekap Materi Mengajar Dosen

</div>

</body>
</html>