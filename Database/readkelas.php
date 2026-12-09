<?php
require "kelas.php";

$data = ambilSemuaKelas();
?>

<h1>Daftar Kelas</h1>
<a href="createkelas.php">
    <button>Tambah Siswa</button>
</a>

    <table border = "1">
        <tr>
            <th>id</th>
            <th>nama kelas</th>
            <th>tingkat</th>
            <th>jurusan</th>
            <th>walikelas</th>
            <th>Aksi</th>
        </tr>
<?php
    foreach($data as $kelas){
    ?>
    <tr>
        <td><?=$kelas["id"]?></td>
        <td><?=$kelas["nama_kelas"]?></td>
        <td><?=$kelas["tingkat"]?></td>
        <td><?=$kelas["jurusan"]?></td>
        <td><?=$kelas["wali_kelas"]?></td>
        <td><a href='updatekelas.php?id=<?=$kelas["id"]?>'><button>Edit</button></a>
        <a href='kelas.php?id=<?=$kelas["id"]?>&aksi=delete' onclick = "return confirm('apakah ingin menghapus data?')"><button>Delete</button></a></td>
    </tr>
    <?php
    }
?>
    </table>