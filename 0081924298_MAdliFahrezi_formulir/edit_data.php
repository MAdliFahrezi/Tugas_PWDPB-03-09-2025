<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM siswa WHERE id = $id";
    $result = $koneksi->query($query);
    $data = $result->fetch_assoc();
    if (!$data) {
        echo "<div style='color:red;text-align:center;'>Data tidak ditemukan.</div>";
        exit;
    }
} else {
    echo "<div style='color:red;text-align:center;'>ID tidak ditemukan.</div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Edit Data Siswa</h2>
        <div class="card shadow mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <form action="proses_edit.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama :</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email :</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat :</label>
                        <textarea id="alamat" name="alamat" class="form-control" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="tampil_data.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>