<?php include 'koneksi.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Pasien</title>
  <link href="style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="index.php">🏥 SIM Rumah Sakit</a>
  </div>
</nav>

<div class="container py-4">
  <div class="glass">
    <h3 class="text-title mb-3">➕ Tambah Data Pasien</h3>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $usia = intval($_POST['usia'] ?? 0);
    $alamat = $_POST['alamat'] ?? '';
    $penyakit = $_POST['penyakit'] ?? '';
    $fotoName = '';

    if (!empty($_FILES['foto']['name'])) {
        $fotoName = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/' . $fotoName);
    }

    $sql = "INSERT INTO pasien (nama, usia, alamat, penyakit, foto) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$nama, $usia, $alamat, $penyakit, $fotoName])) {
        echo "<div class='alert alert-success'>Data berhasil ditambahkan. <a href='index.php'>Lihat data</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan data.</div>";
    }
}
?>

    <form method="post" enctype="multipart/form-data" class="mt-3">
      <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Usia</label>
        <input type="number" name="usia" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Penyakit</label>
        <input type="text" name="penyakit" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Foto Pasien</label>
        <input type="file" name="foto" class="form-control">
      </div>

      <button class="btn btn-gradient">Simpan Data</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

</body>
</html>
