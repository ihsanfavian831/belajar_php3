<?php

require "koneksi.php";

function ambilSemuaGuru(){
    global $conn;

    $query = "SELECT * FROM guru";
    $result = mysqli_query($conn, $query);

    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }
    return $data;
}

function tambahguru($data){
    global $conn;
    $nip = $_POST["nip"];
    $nama = $_POST["nama"];
    $jenis_kelamin = $_POST["jenis_kelamin"];
    $mata_pelajaran = $_POST["mata_pelajaran"];
    $no_hp = $_POST["no_hp"];
    $email = $_POST["email"];
    $alamat = $_POST["alamat"];

    $query = "INSERT INTO guru (nip, nama, jenis_kelamin, mata_pelajaran, no_hp, email, alamat) VALUES 
    ('$nip', '$nama', '$jenis_kelamin', '$mata_pelajaran', '$no_hp', '$email', '$alamat');";
    $result = mysqli_query($conn, $query);
    return $result;
}

function hapusguru($id){
    global $conn;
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
}

function ambilSatuGuru($id){
    global $conn;

    $query = "SELECT * FROM guru WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    if(!$data){
        header('location:readguru.php');
        exit;
    }else{
        return $data;
    }
}

function editGuru($data){
    global $conn;
    $id = $data['id'];
    $query = "SELECT * FROM guru WHERE id = '$id'";
    $guru = mysqli_query($conn,$query);
    $guru = mysqli_fetch_assoc($guru);
    if(!$guru){
        die("data tidak di temukan");
    }
    $nip = $data["nip"];
    $nama = $data["nama"];
    $jenis_kelamin = $data["jenis_kelamin"];
    $mata_pelajaran = $data["mata_pelajaran"];
    $no_hp = $data["no_hp"];
    $email = $data["email"];
    $alamat = $data["alamat"];

    $query = "UPDATE guru SET 
    nip='$nip',
    nama='$nama',
    jenis_kelamin='$jenis_kelamin',
    mata_pelajaran='$mata_pelajaran',
    no_hp='$no_hp',
    email='$email',
    alamat='$alamat'
    WHERE id = '$id'";

    $result = mysqli_query($conn, $query);
    if(!$result){
        echo "<h5 color='red'>Gagal Mengedit data". mysqli_error($conn) ."</h5>";
    }else{
        header('Location:readguru.php');
        exit;
    }
}

if(isset($_GET['aksi'])){
    if($_GET['aksi'] == "create"){
        if(tambahguru($_POST)){
            header("location:readguru.php");
        }else{
            echo "gagal menambah data : " . mysqli_error($conn);
        }
        exit;
    }else if ($_GET['aksi'] == 'delete'){
        if(isset($_GET["id"])){
            hapusguru($_GET['id']);
        }else{
            die("halaman tidak di temukan");
        }
    }else if($_GET['aksi'] == "update"){
        if(editGuru($_POST)){
            header("location:readguru.php");
        }else{
            echo "gagal mengedit data : " . mysqli_error($conn);
        }
        exit;
    }
}


?>