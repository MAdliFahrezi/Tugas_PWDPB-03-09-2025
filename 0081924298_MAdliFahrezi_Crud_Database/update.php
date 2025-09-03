<?php
include "config.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM sekolah WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $sekolah = $_POST['sekolah'];
    $jurusan = $_POST['jurusan'];
    $no_hp   = $_POST['no_hp'];
    $alamat  = $_POST['alamat'];

    $sql = "UPDATE sekolah SET 
                nama='$nama',
                sekolah='$sekolah',
                jurusan='$jurusan',
                no_hp='$no_hp',
                alamat='$alamat'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil diperbarui. <a href='index.php'>Kembali</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
</head>
<body>
    <h2>Edit Data Sekolah</h2>
    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>

        <label>Sekolah:</label><br>
        <input type="text" name="sekolah" value="<?= $data['sekolah']; ?>" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" required><br><br>

        <label>No HP:</label><br>
        <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>"><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat"><?= $data['alamat']; ?></textarea><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
