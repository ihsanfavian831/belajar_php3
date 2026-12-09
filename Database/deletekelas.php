<?php
    require "koneksi.php";

    $id;
    $kelas;
    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $query = "SELECT * FROM kelas WHERE id = '$id'";
        $kelas = mysqli_query($conn,$query);
        $kelas = mysqli_fetch_assoc($kelas);
        if(!$kelas){
            die("data tidak ditemukan");
        }else{
            $query = "DELETE FROM kelas WHERE id = $id";
            $hapus = mysqli_query($conn, $query);
            if(!$hapus){
                echo("gagal menghapus data");
                sleep(5);
                header("location:readkelas.php");
            }else{
                header("location:readkelas.php");
                exit;
            }
        }
    }else{
        die ("halaman tidak di temukan");
    }
?>