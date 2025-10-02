<?php
$koneksi = new mysqli("localhost", "root", "", "todo_list_nama");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
