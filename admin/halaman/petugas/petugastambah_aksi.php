<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])){
    $namapetugas = $_POST['namapetugas'];
    $username = $_POST['username'];
    $hp = $_POST['hp'];
    $password = $_POST['pass'];
    $cpassword = $_POST['cpass'];

    if($password != $cpassword) {
        echo "<script>alert('Password Tidak Sesuai');</script>";
        header("Location: ../../index.php?page=petugastambah");
        exit;
    }

    $sql = "INSERT INTO tbl_petugas (namapetugas, hp, username, password)
            VALUE ('$namapetugas', '$hp', '$username', '$password')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data Berhasil di Simpan');</script>";
        header("Location: ../../index.php?page=petugas");
    } else {
        echo "<script>alert('Data Gagal di Simpan');</script>";
        header("Location: ../../index.php?page=petugastambah");
    }
}
?>