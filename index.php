<?php include 'koneksi.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>SIM Rumah Sakit - Data Pasien</title>
  <link href="style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="index.php">🏥 SIM Rumah Sakit</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Data Pasien</a></li>
        <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Pasien</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="glass mb-4 text-center">
    <div class="text-title">📋 Data Pasien Rumah Sakit</div>
    <small>Desain modern: gradient + glassmorphism</small>
  </div>

  <div class="glass">
    <div class="d-flex justify-content-between mb-3">
      <a href="tambah.php" class="btn btn-gradient">➕ Tambah Pasien</a>
      <form method="GET" class="d-flex" style="width:360px;">
        <input type="text" name="cari" class="form-control me-2" placeholder="Cari nama...">
        <button class="btn btn-gradient">Cari</button>
      </form>
    </div>

    <div class="table-responsive">
    <table class="table table-custom table-bordered align-middle">
      <thead>
        <tr>
          <th>ID</th><th>Foto</th><th>Nama</th><th>Usia</th><th>Alamat</th><th>Penyakit</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
<?php
$query = "SELECT * FROM pasien ORDER BY id DESC";
$params = [];
if (!empty($_GET['cari'])) {
    $query = "SELECT * FROM pasien WHERE nama LIKE ? ORDER BY id DESC";
    $params[] = "%".$_GET['cari']."%";
}
$stmt = $pdo->prepare($query);
$stmt->execute($params);
while ($row = $stmt->fetch()) {
    $img = 'uploads/' . ($row['foto'] ? $row['foto'] : 'sample_patient.png');
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td><img src='{$img}' class='patient-thumb' alt='foto'></td>";
    echo "<td>{$row['nama']}</td>";
    echo "<td>{$row['usia']}</td>";
    echo "<td>{$row['alamat']}</td>";
    echo "<td>{$row['penyakit']}</td>";
    echo "<td>
            <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
            <a href='hapus.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
          </td>";
    echo "</tr>";
}
?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<div class="footer">SIM Rumah Sakit &bull; contoh proyek tugas kuliah</div>
</body>
</html>
