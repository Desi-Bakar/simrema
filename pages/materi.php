<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location: ../auth/login.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Rekap Materi Ajar</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6fb;
font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
position:fixed;
height:100vh;
width:240px;
background:linear-gradient(180deg,#5b6cff,#6d7bff);
color:white;
padding:30px 20px;
}

.sidebar h4{
font-weight:700;
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
border-radius:8px;
margin-bottom:10px;
}

.sidebar a:hover{
background:rgba(255,255,255,0.2);
}

/* MAIN */

.main{
margin-left:240px;
padding:30px;
}

/* HEADER */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

/* TABLE CARD */

.table-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* BUTTON */

.btn-tambah{
background:#2ecc71;
color:white;
}

.btn-tambah:hover{
background:#27ae60;
color:white;
}

/* TABLE */

table{
margin-top:15px;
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

<!-- SIDEBAR -->

<div class="sidebar">

<h4>simrema</h4>

<a href="dashboard.php">Dashboard</a>
<a href="materi.php">Rekap Materi Ajar</a>
<a href="#">Pemesanan</a>
<a href="#">Profil</a>

<div style="position:absolute; bottom:30px;">
<a href="../auth/logout.php">Logout</a>
</div>

</div>


<!-- MAIN -->

<div class="main">

<!-- HEADER -->

<div class="topbar">

<h5>Rekap Materi Ajar</h5>

<div>
Selamat Datang, <?php echo $_SESSION['nama']; ?>
</div>

</div>


<!-- CONTENT -->

<div class="table-card">

<div class="d-flex justify-content-between align-items-center">

<h5>Rekap Mata Kuliah</h5>

<a href="tambah_materi.php" class="btn btn-tambah">
+ Tambah Materi
</a>

</div>

<table class="table table-bordered">

<thead class="table-light">

<tr>
<th>Tanggal</th>
<th>Mata Kuliah</th>
<th>Pertemuan</th>
<th>Materi</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<tr>
<td>01/01/2026</td>
<td>MikroTik</td>
<td>3</td>
<td>IP Address</td>
<td>
<a href="#" class="btn btn-primary btn-sm">Detail</a>
</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>CISCO</td>
<td>6</td>
<td>Routing</td>
<td>
<a href="#" class="btn btn-primary btn-sm">Detail</a>
</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Linux Server</td>
<td>9</td>
<td>Perintah Dasar CLI</td>
<td>
<a href="#" class="btn btn-primary btn-sm">Detail</a>
</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Docker</td>
<td>4</td>
<td>Container</td>
<td>
<a href="#" class="btn btn-primary btn-sm">Detail</a>
</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Python</td>
<td>6</td>
<td>Library Kunci</td>
<td>
<a href="#" class="btn btn-primary btn-sm">Detail</a>
</td>
</tr>

</tbody>

</table>


<!-- PAGINATION -->

<div class="d-flex justify-content-between align-items-center">

<small>Menampilkan 1 hingga 4 dari 7 data</small>

<div>

<button class="btn btn-light btn-sm"><</button>
<button class="btn btn-primary btn-sm">1</button>
<button class="btn btn-light btn-sm">2</button>
<button class="btn btn-light btn-sm">3</button>
<button class="btn btn-light btn-sm">></button>

</div>

</div>

</div>


<div class="footer">

©2025 | Aplikasi Rekap Materi Mengajar Dosen.

</div>

</div>

</body>
</html>