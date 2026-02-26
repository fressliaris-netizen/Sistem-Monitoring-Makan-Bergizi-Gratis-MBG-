<?php
require_once 'koneksi/koneksi.php';
mysqli_query($conn, "UPDATE kelas SET status_mbg='Belum', waktu_terima=NULL");
header("Location: index.php");
?>