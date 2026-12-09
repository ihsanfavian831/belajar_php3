<?php
require "koneksi.php";
$id;
$siswa;
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $query = "SELECT * FROM siswa WHERE id = '$id'";
    $siswa = mysqli_query($conn,$query);
    $siswa = mysqli_fetch_assoc($siswa);
}else{
    die ("halaman tidak di temukan");
}

if(isset($_POST["proses"])){
    $nis = $_POST["nis"];
    $nama = $_POST["nama"];
    $kelamin = $_POST["kelamin"] ?? "";
    $alamat = $_POST["alamat"];
    $kelas = $_POST["kelas"];
    $no_hp = $_POST["no_hp"];

    $query = "UPDATE siswa SET 
    nis = '$nis',
    nama = '$nama',
    kelamin = '$kelamin',
    alamat = '$alamat',
    kelas = '$kelas',
    no_hp = '$no_hp' WHERE id = '$id'
    ;";
    $result = mysqli_query($conn,$query);

    if(!$result){
        echo "<h5 color='red'>Gagal menambah data". mysqli_error($conn) ."</h5>";
    }else{
        header('Location:read.php');
        exit;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
    <h1>Update</h1>
    <form action="" method="post">
        <label for="nis">NIS : </label>
        <input type="number" name="nis" id="nis" value="<?= $siswa['nis']?>">
        <br>
        <label for="nama">Nama : </label>
        <input type="text" name="nama" id="nama" value="<?= $siswa['nama']?>">
        <br>
        <label for="kelamin">Jenis Kelamin : </label>
        <?php
        if($siswa['kelamin'] == "L"){
            ?>
            <input type="radio" name="kelamin" id="kelamin" value="L" checked> Laki Laki
            <input type="radio" name="kelamin" id="kelamin" value="P"> Perempuan
        <?php
        }else{
            ?>
            <input type="radio" name="kelamin" id="kelamin" value="L"> Laki Laki
            <input type="radio" name="kelamin" id="kelamin" value="P" checked> Perempuan
            <?php
        }
        ?>
        <br>
        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat"><?= $siswa['alamat']?></textarea>
        <br>
        <label for="kelas">Kelas : </label>
        <input type="text" name="kelas" id="kelas" value="<?= $siswa['kelas']?>">
        <br>
        <label for="no_hp">No handphone : </label>
        <input type="text" name="no_hp" id="no_hp" value="<?= $siswa['no_hp']?>">
        <br>
        <input type="submit" name="proses" value="proses">
        <input type="reset">
    </form>
</body>
</html>