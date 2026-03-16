<?php

include '../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM materi WHERE id_materi='$id'");

$data = mysqli_fetch_assoc($query);

?>

<h2>Edit Materi</h2>

<form action="../proses/edit_materi.php" method="POST">

<input type="hidden" name="id" value="<?php echo $data['id_materi']; ?>">

<label>Judul Materi</label>
<br>
<input type="text" name="judul" value="<?php echo $data['judul_materi']; ?>">
<br><br>

<label>Deskripsi</label>
<br>
<textarea name="deskripsi"><?php echo $data['deskripsi']; ?></textarea>
<br><br>

<label>Tanggal Upload</label>
<br>
<input type="date" name="tanggal" value="<?php echo $data['tanggal_upload']; ?>">
<br><br>

<button type="submit">Update</button>

</form>