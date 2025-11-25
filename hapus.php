<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    // optional: delete photo file (not required)
    $stmt = $pdo->prepare('SELECT foto FROM pasien WHERE id=?');
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if ($r && $r['foto']) {
        $f = __DIR__ . '/uploads/' . $r['foto'];
        if (file_exists($f)) @unlink($f);
    }

    $stmt = $pdo->prepare('DELETE FROM pasien WHERE id=?');
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
?>
