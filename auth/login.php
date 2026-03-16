<?php
session_start();

$conn = mysqli_connect("localhost","root","","simrema");

$error = false;

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($query) > 0){

$data = mysqli_fetch_assoc($query);

$_SESSION['login'] = true;
$_SESSION['nama'] = $data['nama'];

header("Location: ../pages/dashboard.php");

}else{

$error = true;

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login SIMREMA</title>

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
padding:20px 80px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.logo{
height:60px;
}

.user{
display:flex;
align-items:center;
gap:10px;
color:#555;
}

/* LOGIN CARD */

.login-card{
background:white;
padding:35px;
border-radius:10px;
box-shadow:0 4px 20px rgba(0,0,0,0.08);
}

/* BUTTON */

.btn-login{
background:#5b6cff;
color:white;
}

.btn-login:hover{
background:#4a5be0;
color:white;
}

/* POPUP */

.error-modal{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.3);
display:flex;
align-items:center;
justify-content:center;
}

.modal-box{
background:white;
padding:30px;
border-radius:10px;
text-align:center;
width:350px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.icon-error{
width:60px;
height:60px;
background:#e74c3c;
color:white;
font-size:30px;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
margin:auto;
margin-bottom:15px;
}

.btn-ok{
background:#5b6cff;
color:white;
width:120px;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

<img src="assets/logo.png" class="logo">

<div class="user">

Selamat Datang Dosen

<img src="assets/avatar.png" width="35">

</div>

</div>


<!-- LOGIN FORM -->

<div class="container">

<div class="row justify-content-center" style="margin-top:120px">

<div class="col-md-4">

<div class="login-card">

<h5 class="mb-4">LOGIN</h5>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control" placeholder="Email">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password" name="password" class="form-control" placeholder="Password">

</div>

<button name="login" class="btn btn-login w-100">

Login

</button>

</form>

<div class="d-flex justify-content-between mt-3">

<a href="lupa_password.php">Lupa Password?</a>

<a href="register.php" style="color:green">Daftar Akun</a>

</div>

</div>

</div>

</div>

</div>


<?php if($error) : ?>

<!-- POPUP ERROR -->

<div class="error-modal">

<div class="modal-box">

<div class="icon-error">

!

</div>

<h5>Incorrect Password</h5>

<p style="font-size:13px;color:#777">

The password you entered is incorrect.

</p>

<button class="btn btn-ok" onclick="closeModal()">

OK

</button>

</div>

</div>

<?php endif; ?>


<script>

function closeModal(){

document.querySelector('.error-modal').style.display='none';

}

</script>

</body>
</html>
```
