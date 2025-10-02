<?php include 'koneksi.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $deadline = $_POST['deadline'];

    $koneksi->query("INSERT INTO tugas (nama, tugas, deadline) VALUES ('$nama', '$tugas', '$deadline')");
    header("Location: index.php");
}
?>
<h2>Tambah Tugas</h2>
<form method="post">
    Nama: 
   <select name="nama">
    <option value="Ani">Ani</option>
    <option value="Budi">Budi</option>
    <option value="Citra">Citra</option>
    <option value="Doni">Doni</option>
</select>


    Tugas: <input type="text" name="tugas"><br><br>
    Deadline: <input type="date" name="deadline"><br><br>
    <button type="submit">Simpan</button>
</form>
