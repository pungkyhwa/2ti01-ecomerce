<?php
    include "function.php";
    $id = $_GET['id'];
    global $conn;
    // row data dari sql
    $queri = "DELETE FROM bank WHERE id_bank = $id";
    $hapus = mysqli_query($conn,$queri);
    echo "<script type='text/javascript'>alert('berhasil di hapus ');  window.location.href = 'index.php?page=halaman/bank/tampil'; </script>";

?>
