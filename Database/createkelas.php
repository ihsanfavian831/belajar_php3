<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas</title>
</head>
<body>
    <h1>Tambah Kelas</h1>
    <form action="kelas.php?aksi=create" method="post">
        <label for="nama_kelas">Nama Kelas : </label>
        <input type="text" name="nama_kelas" id="nama_kelas">
        <br>
        <label for="tingkat">Tingkat : </label>
        <input type="number" name="tingkat" id="tingkat" max = "12">
        <br>
        <label for="jurusan">jurusan</label>
        <input type="text" name="jurusan" id="jurusan"></input>
        <br>
        <label for="wali_kelas">Wali Kelas : </label>
        <input type="text" name="wali_kelas" id="wali_kelas">
        <br>
        <input type="submit" name="proses" value="proses">
        <input type="reset">
    </form>
</body>
</html>