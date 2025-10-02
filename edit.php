<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM tugas WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $deadline = $_POST['deadline'];
    
    $koneksi->query("UPDATE tugas SET nama='$nama', tugas='$tugas', deadline='$deadline' WHERE id=$id");
    header("Location: index.php");
}
?>
<h2>Edit Tugas</h2>
<form method="post">
    Nama: <input type="text" name="nama" value="<?= $data['nama'] ?>"><br><br>
    Tugas: <input type="text" name="tugas" value="<?= $data['tugas'] ?>"><br><br>
    Deadline: <input type="date" name="deadline" value="<?= $data['deadline'] ?>"><br><br>
    <button type="submit">Update</button>
</form>
