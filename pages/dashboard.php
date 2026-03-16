<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - SIMREMA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6fb;
font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
height:100vh;
background:linear-gradient(180deg,#5b6cff,#6f7efc);
color:white;
padding:30px 20px;
position:fixed;
width:240px;
}

.sidebar h3{
font-weight:700;
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px 10px;
border-radius:8px;
margin-bottom:10px;
}

.sidebar a:hover{
background:rgba(255,255,255,0.15);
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
margin-bottom:30px;
}

.topbar h4{
font-weight:600;
}

/* CARDS */

.stat-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
display:flex;
align-items:center;
gap:15px;
}

.stat-icon{
width:50px;
height:50px;
display:flex;
align-items:center;
justify-content:center;
border-radius:8px;
font-size:24px;
}

.icon-yellow{
background:#fff4cc;
}

.icon-green{
background:#dff5e3;
}

/* TABLE */

.table-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
margin-top:25px;
}

/* FOOTER */

.footer{
text-align:center;
font-size:12px;
color:#777;
margin-top:20px;
}

</style>

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

<h3>simrema</h3>

<a href="#">Dashboard</a>
<a href="materi.php">Rekap Materi Ajar</a>
<a href="#">Pemesanan</a>
<a href="#">Profil</a>

<div style="position:absolute; bottom:30px;">
<a href="#">Logout</a>
</div>

</div>


<!-- MAIN CONTENT -->

<div class="main">

<!-- HEADER -->

<div class="topbar">

<h4>Dashboard</h4>

<div>
Selamat Datang, Dosen Shazil
</div>

</div>


<!-- STAT CARDS -->

<div class="row g-3">

<div class="col-md-4">

<div class="stat-card">

<div class="stat-icon icon-yellow">
📁
</div>

<div>
<div>Total Materi</div>
<h5>12</h5>
</div>

</div>

</div>


<div class="col-md-4">

<div class="stat-card">

<div class="stat-icon icon-green">
📚
</div>

<div>
<div>Total Mata Kuliah</div>
<h5>12</h5>
</div>

</div>

</div>

</div>


<!-- TABLE -->

<div class="table-card">

<div class="d-flex justify-content-between mb-3">

<div>
<b>Materi Terakhir</b><br>
<small>Menampilkan 5 materi terakhir</small>
</div>

<a href="#">Lihat Semua Materi</a>

</div>

<table class="table">

<thead>
<tr>
<th>Tanggal</th>
<th>Mata Kuliah</th>
<th>Pertemuan</th>
<th>Materi</th>
</tr>
</thead>

<tbody>

<tr>
<td>01/01/2026</td>
<td>MikroTik</td>
<td>3</td>
<td>IP Address</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>CISCO</td>
<td>6</td>
<td>Routing</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Linux Server</td>
<td>9</td>
<td>Perintah Dasar CLI</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Docker</td>
<td>4</td>
<td>Container</td>
</tr>

<tr>
<td>01/01/2026</td>
<td>Python</td>
<td>6</td>
<td>Library Kunci</td>
</tr>

</tbody>

</table>

</div>


<div class="footer">

©2025 | Aplikasi Rekap Materi Mengajar Dosen

</div>

</div>

</body>
</html>