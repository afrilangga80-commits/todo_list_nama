<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tugas</title>
    <style>
        table, th, td {
            border: 1px solid black; border-collapse: collapse;
            padding: 8px;
        }
        .selesai {
            background-color: #d3ffd3;
        }
    </style>
</head>
<body>
<h2>Daftar Tugas</h2>
<a href="tambah.php">+ Tambah Tugas</a>
<table>
    <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Tugas</th>
        <th>Deadline</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $query = $koneksi->query("SELECT * FROM tugas");
    while ($row = $query->fetch_assoc()) {
        echo "<tr" . ($row['status'] == 'selesai' ? " class='selesai'" : "") . ">";
        echo "<td>$no</td>";
        echo "<td>{$row['nama']}</td>";
        echo "<td>{$row['tugas']}</td>";
        echo "<td>{$row['deadline']}</td>";
        echo "<td>" . ($row['status'] == 'selesai' ? "Tugas Selesai" : "belum selesai") . "</td>";
        echo "<td>";
        if ($row['status'] == 'belum selesai') {
            echo "<a href='edit.php?id={$row['id']}'>Edit</a> ";
            echo "<a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Yakin?')\">Hapus</a> ";
            echo "<a href='selesai.php?id={$row['id']}'>Tandai Selesai</a>";
        } else {
            echo "Tugas Selesai";
        }
        echo "</td></tr>";
        $no++;
    }
    ?>
</table>
</body>
</html>
