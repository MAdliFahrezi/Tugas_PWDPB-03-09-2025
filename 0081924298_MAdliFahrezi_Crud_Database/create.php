<?php
include "config.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
</head>
<body>
    <h2>Tambah Data Sekolah</h2>
    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Sekolah:</label><br>
        <input type="text" name="sekolah" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br><br>

        <label>No HP:</label><br>
        <input type="text" name="no_hp"><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat"></textarea><br><br>

        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama    = $_POST['nama'];
        $sekolah = $_POST['sekolah'];
        $jurusan = $_POST['jurusan'];
        $no_hp   = $_POST['no_hp'];
        $alamat  = $_POST['alamat'];

        $sql = "INSERT INTO sekolah (nama, sekolah, jurusan, no_hp, alamat)
                VALUES ('$nama', '$sekolah', '$jurusan', '$no_hp', '$alamat')";

        if (mysqli_query($conn, $sql)) {
            echo "Data berhasil disimpan. <a href='index.php'>Lihat Data</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>
