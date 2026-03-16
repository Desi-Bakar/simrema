<!DOCTYPE html>
<html>
<head>

<title>SIMREMA Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
background:#f1f5f9;
font-family:Arial, Helvetica, sans-serif;
}

.sidebar{
width:250px;
height:100vh;
position:fixed;
background:#0f172a;
color:white;
}

.sidebar h4{
padding:20px;
font-weight:bold;
}

.sidebar a{
display:block;
padding:12px 20px;
color:white;
text-decoration:none;
}

.sidebar a:hover{
background:#1e293b;
}

.content{
margin-left:250px;
padding:25px;
}

.topbar{
background:white;
padding:15px 20px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.08);
margin-bottom:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.card-dashboard{
border:none;
border-radius:12px;
padding:20px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>