<?php
require 'koneksi.php';
require 'fungsi.php';

// 1. Validasi ID dari GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid. <a href='index.php'>Kembali</a>");
}
$id = (int) $_GET['id'];

// 2. Ambil 1 data pakai Prepared Statement
$stmt = $koneksi->prepare("SELECT * FROM tbl_kontak_2611500060 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// 3. Kalau data tidak ditemukan
if (!$data) {
    die("Data dengan ID $id tidak ditemukan. <a href='index.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Kontak</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Edit Kontak - ID <?= $data['id'] ?></h2>
<form>
  Nama: <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>"><br><br>
  Email: <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>"><br><br>
  Semester: <input type="number" name="semester" value="<?= htmlspecialchars($data['semester']) ?>"><br><br>
  Tanggal: <input type="date" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>"><br><br>
  Jenis Pesan: <input type="text" name="jenis_pesan" value="<?= htmlspecialchars($data['jenis_pesan']) ?>"><br><br>
  Minat: <input type="text" name="minat" value="<?= htmlspecialchars($data['minat']) ?>"><br><br>
  Prodi: <input type="text" name="prodi" value="<?= htmlspecialchars($data['prodi']) ?>"><br><br>
  Pesan: <textarea name="pesan"><?= htmlspecialchars($data['pesan']) ?></textarea><br><br>

  <p><i>Catatan P13: Form ini hanya menampilkan data lama (prefill). Proses UPDATE belum dibuat.</i></p>
  <a href="index.php">Kembali ke Daftar</a>
</form>
</body>
</html>