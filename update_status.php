<?php 

require_once "koneksi/koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $now = date('Y-m-d H:i:s');
    mysqli_query($conn, "UPDATE kelas SET status_mbg='Sudah', waktu_terima='now' WHERE id=$id");
}
header("location: index.php");
?>