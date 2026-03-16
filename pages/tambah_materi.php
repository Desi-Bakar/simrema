<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SIMREMA - Pemesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fb;
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar */

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    background:#5b6fd6;
    color:white;
}

.sidebar h3{
    padding:20px;
    font-weight:bold;
}

.sidebar a{
    display:block;
    padding:15px 25px;
    color:white;
    text-decoration:none;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* Content */

.main{
    margin-left:260px;
}

.topbar{
    background:white;
    padding:15px 25px;
    border-bottom:1px solid #ddd;
}

.card-form{
    max-width:700px;
    margin:40px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.btn-simpan{
    background:#3bb273;
    color:white;
}

.footer{
    text-align:center;
    margin-top:40px;
    color:#777;
}

</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

    <h3>simrema</h3>

    <a href="#">Dashboard</a>
    <a href="#">Rekap Materi Ajar</a>
    <a href="#">Pemesanan</a>
    <a href="#">Profil</a>

    <div style="position:absolute; bottom:20px; width:100%">
        <a href="#">Logout</a>
    </div>

</div>


<!-- Main Content -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between">

        <h5>Pemesanan</h5>

        <div>
            Selamat Datang, Dosen Shazil
        </div>

    </div>


    <!-- Form -->
    <div class="container">

        <h3 class="mt-4 mb-3">Tambah Materi Ajar</h3>

        <div class="card card-form">

            <form>

                <div class="mb-3">
                    <label class="form-label">Mata Kuliah</label>
                    <input type="text" class="form-control" placeholder="Mata Kuliah">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pertemuan</label>
                    <input type="number" class="form-control" placeholder="Pertemuan">
                </div>

                <div class="mb-3">
                    <label class="form-label">Materi</label>
                    <textarea class="form-control" rows="3" placeholder="Materi ..."></textarea>
                </div>

                <div class="text-end">

                    <button type="submit" class="btn btn-simpan px-4">
                        Simpan
                    </button>

                    <button type="reset" class="btn btn-secondary px-4">
                        Batal
                    </button>

                </div>

            </form>

        </div>

        <div class="footer">
            ©2025 | Aplikasi Rekap Materi Mengajar Dosen.
        </div>

    </div>

</div>

</body>
</html>