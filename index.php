<?php
$nama = "";
$nim = "";
$ujian = "";

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $ujian = $_POST['ujian'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Peserta Ujian</title>
</head>
<body>

<h2>Form Tambah Peserta Ujian</h2>

<form method="POST">

Nama Peserta : <br>
<input type="text" name="nama" required>
<br><br>

NIM : <br>
<input type="text" name="nim" required>
<br><br>

Mata Ujian : <br>
<input type="text" name="ujian" required>
<br><br>

<input type="submit" name="submit" value="Tambah">

</form>

<hr>

<h3>Data Peserta</h3>

<?php
if(isset($_POST['submit'])){
    echo "Nama Peserta : $nama <br>";
    echo "NIM : $nim <br>";
    echo "Mata Ujian : $ujian <br>";
}
?>

</body>
</html>