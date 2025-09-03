<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Daftar Siswa</h2>
        <?php
        $query = "SELECT * FROM siswa";
        $result = $koneksi->query($query);

        if (!$result) {
            echo "<div class='alert alert-danger'>Query gagal: " . $koneksi->error . "</div>";
        } elseif ($result->num_rows > 0) {
            echo "<table class='table table-bordered table-striped shadow'>
                    <thead class='table-dark'>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>". htmlspecialchars($row['id']) ."</td>
                        <td>". htmlspecialchars($row['nama']) ."</td>
                        <td>". htmlspecialchars($row['email']) ."</td>
                        <td>". htmlspecialchars($row['alamat']) ."</td>
                        <td>
                            <a href='edit_data.php?id=". $row['id'] ."' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='hapus_data.php?id=". $row['id'] ."' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-info text-center'>Tidak ada data siswa.</div>";
        }
        ?>
        <div class="mt-3 text-center">
            <a href="tambah_data.php" class="btn btn-success">Tambah Siswa</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>