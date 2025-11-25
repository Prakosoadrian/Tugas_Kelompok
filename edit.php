<?php include 'koneksi.php'; 
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare('SELECT * FROM pasien WHERE id = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Pasien</title>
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
    <h3 class="text-title mb-3">✏ Edit Data Pasien</h3>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $usia = intval($_POST['usia'] ?? 0);
    $alamat = $_POST['alamat'] ?? '';
    $penyakit = $_POST['penyakit'] ?? '';
    $fotoName = $data['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $fotoName = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/' . $fotoName);
    }

    $sql = "UPDATE pasien SET nama=?, usia=?, alamat=?, penyakit=?, foto=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$nama, $usia, $alamat, $penyakit, $fotoName, $id])) {
        echo "<div class='alert alert-success'>Data berhasil diperbarui. <a href='index.php'>Lihat data</a></div>";
        // refresh data
        $stmt = $pdo->prepare('SELECT * FROM pasien WHERE id = ?'); $stmt->execute([$id]); $data = $stmt->fetch();
    } else {
        echo "<div class='alert alert-danger'>Gagal memperbarui data.</div>";
    }
}
?>

    <form method="post" enctype="multipart/form-data" class="mt-3">
      <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Usia</label>
        <input type="number" name="usia" value="<?php echo $data['usia']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Penyakit</label>
        <input type="text" name="penyakit" value="<?php echo htmlspecialchars($data['penyakit']); ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Foto Pasien (biarkan jika tidak ingin mengubah)</label>
        <input type="file" name="foto" class="form-control">
        <div class="mt-2"><img src="uploads/<?php echo $data['foto'] ?: 'sample_patient.png'; ?>" class="patient-thumb" alt="foto"></div>
      </div>

      <button class="btn btn-gradient">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

</body>
</html>
