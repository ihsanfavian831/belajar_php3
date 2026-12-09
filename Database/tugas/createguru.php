<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru</title>
</head>
<body>
    <h1>Tambah Guru</h1>
    <form action="guru.php?aksi=create" method="post">
        <label for="nip">Nip : </label>
        <input type="number" name="nip" id="nip">
        <br>
        <label for="nama">Nama : </label>
        <input type="text" name="nama" id="nama" max = "12">
        <br>
        <label for="jenis_kelamin">Jenis Kelamin : </label>
        <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="L"> Laki Laki
        <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P"> Perempuan
        <br>
        <label for="mata_pelajaran">Mata Pelajaran : </label>
        <input type="text" name="mata_pelajaran" id="mata_pelajaran">
        <br>
        <label for="no_hp">No HP : </label>
        <input type="number" name="no_hp" id="no_hp">
        <br>
        <label for="email">Email : </label>
        <input type="text" name="email" id="email">
        <br>
        <label for="alamat">Alamat : </label>
        <textarea type="text" name="alamat" id="alamat"></textarea>
        <br>
        <input type="submit" name="proses" value="proses">
        <input type="reset">
    </form>
</body>
</html>