<?php 
$host = "localhost";
$user = "root";
$pass = "";
$db = "mbg-db";

$conn = mysqli_connect($host, $user, $pass, $db );

if (!$conn) {
    die ("gagal konek" . mysqli_connect_error());
}
?>