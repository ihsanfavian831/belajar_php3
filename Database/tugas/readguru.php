<?php
require "guru.php";

$data = ambilSemuaGuru();
?>

<h1>Daftar Guru</h1>
<a href="createguru.php">
    <button>Tambah Guru</button>
</a>

    <table border = "1">
        <tr>
            <th>id</th>
            <th>nip</th>
            <th>nama</th>
            <th>jenis kelamin</th>
            <th>mata pelajaran</th>
            <th>no hp</th>
            <th>email</th>
            <th>alamat</th>
            <th>Aksi</th>
        </tr>
<?php
    foreach($data as $guru){
    ?>
    <tr>
        <td><?=$guru["id"]?></td>
        <td><?=$guru["nip"]?></td>
        <td><?=$guru["nama"]?></td>
        <td><?=$guru["jenis_kelamin"]?></td>
        <td><?=$guru["mata_pelajaran"]?></td>
        <td><?=$guru["no_hp"]?></td>
        <td><?=$guru["email"]?></td>
        <td><?=$guru["alamat"]?></td>
        <td><a href='updateguru.php?id=<?=$guru["id"]?>'><button>Edit</button></a>
        <a href='guru.php?id=<?=$guru["id"]?>&aksi=delete' onclick = "return confirm('apakah ingin menghapus data?')"><button>Delete</button></a></td>
    </tr>
    <?php
    }
?>
    </table>