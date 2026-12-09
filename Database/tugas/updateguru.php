<?php
require 'guru.php';
$id = $_GET['id'];

$guru = ambilSatuGuru($id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru</title>
</head>
<body>
    <h1>Edit Guru</h1>
    <form action="guru.php?aksi=update" method="POST">
        <input type="number" name="id" id="id" value="<?=$guru['id']?>" style="display:none;">
        <br>
        <label for="nip">Nip : </label>
        <input type="number" name="nip" id="nip" value="<?= $guru['nip']?>">
        <br>
        <label for="nama">Nama : </label>
        <input type="text" name="nama" id="nama" max = "12" value="<?= $guru['nama']?>">
        <br>
        <label for="kelamin">Jenis Kelamin : </label>
        <?php
        if($guru['jenis_kelamin'] == "L"){
            ?>
            <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="L" checked> Laki Laki
            <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P"> Perempuan
        <?php
        }else{
            ?>
            <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="L"> Laki Laki
            <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P" checked> Perempuan
            <?php
        }
        ?>
        <br>
        <label for="mata_pelajaran">Mata Pelajaran : </label>
        <input type="text" name="mata_pelajaran" id="mata_pelajaran" max = "12" value="<?= $guru['mata_pelajaran']?>">
        <br>
        <label for="no_hp">No HP</label>
        <input type="number" name="no_hp" id="no_hp" value="<?= $guru['no_hp']?>">
        <br>
        <label for="email">Email</label>
        <input type="text" name="email" id="email" value="<?= $guru['email']?>">
        <br>
        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat"><?= $guru['alamat']?></textarea>
        <br>
        <input type="submit" name="proses" value="proses">
        <input type="reset">
    </form>
</body>
</html>