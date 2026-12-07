<?php 
    include "function.php";
    global $conn;
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT id_user, nm_user, jns_kelamin, no_telp, email, alamat, username, password, role FROM user WHERE username ='$username' and password='$password' ";
    $cek = mysqli_query($conn,$query);
    $hasil = mysqli_num_rows($cek);
    if($hasil > 0){
        echo "<script type='text/javascript'>window.location.href = 'media.php?page=home'; </script>";
    }else{
        echo "<script type='text/javascript'>alert('Username Atau Password Salah ');  window.location.href = 'index.php'; </script>";
    }

?>