<?php
    require "koneksi.php";

    $id;
    $guru;
    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $query = "SELECT * FROM guru WHERE id = '$id'";
        $guru = mysqli_query($conn,$query);
        $guru = mysqli_fetch_assoc($guru);
        if(!$guru){
            die("data tidak ditemukan");
        }else{
            $query = "DELETE FROM guru WHERE id = $id";
            $hapus = mysqli_query($conn, $query);
            if(!$hapus){
                echo("gagal menghapus data");
                sleep(5);
                header("location:readguru.php");
            }else{
                header("location:readguru.php");
                exit;
            }
        }
    }else{
        die ("halaman tidak di temukan");
    }
?>