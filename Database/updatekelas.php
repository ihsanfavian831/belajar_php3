<?php
require 'kelas.php';
$id = $_GET['id'];

$kelas = ambilSatuKelas($id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas</title>
</head>
<body>
    <h1>Edit Kelas</h1>
    <form action="kelas.php?aksi=update" method="POST">
        <input type="number" name="id" id="id" value="<?=$kelas['id']?>" style="display:none;">
        <br>
        <label for="nama_kelas">Nama kelas : </label>
        <input type="text" name="nama_kelas" id="nama_kelas" value="<?= $kelas['nama_kelas']?>">
        <br>
        <label for="tingkat">Tingkat : </label>
        <input type="text" name="tingkat" id="tingkat" max = "12" value="<?= $kelas['tingkat']?>">
        <br>
        <label for="jurusan">Jurusan : </label>
        <input type="text" name="jurusan" id="jurusan" value="<?= $kelas['jurusan']?>">
        <br>
        <label for="wali_kelas">Wali kelas</label>
        <input type="text" name="wali_kelas" id="wali_kelas" value="<?= $kelas['wali_kelas']?>">
        <br>
        <input type="submit" name="proses" value="proses">
        <input type="reset">
    </form>
</body>
</html>