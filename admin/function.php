<?php 
    $host       = "localhost";
    $username   = "root";
    $password   = "root";
    $dbName     = "2ti01";

    $conn = mysqli_connect($host, $username, $password, $dbName);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    function tampil($query){
        global $conn;
        $result = mysqli_query($conn, $query);
        while ($data = mysqli_fetch_assoc($result)){
            $datas[] = $data;
        }
        return $datas;
    }
    
?>