<?php
include "config.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
</head>
<body>
    <h2>Data Sekolah</h2>
    <a href="create.php">+ Tambah Data</a>
    <br><br>
    <table Border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Sekolah</th>
            <th>Jurusan</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM sekolah");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['sekolah']}</td>
                    <td>{$row['jurusan']}</td>
                    <td>{$row['no_hp']}</td>
                    <td>{$row['alamat']}</td>
                    <td>
                        <a href='update.php?id={$row['id']}'>Edit</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
