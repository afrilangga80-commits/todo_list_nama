<?php
include 'koneksi.php';
$id = $_GET['id'];
$koneksi->query("UPDATE tugas SET status='selesai' WHERE id=$id");
header("Location: index.php");
?>
