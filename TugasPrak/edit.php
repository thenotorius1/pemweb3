<?php
include 'koneksi.php';

//ID (GET)
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
  //ambil data mahasiswa berdasarkan ID
  $result = $mysqli->query("SELECT * FROM mahasiswa WHERE id = $id");

if ($result->num_rows == 0) {
  echo "<script>alert('Data mahasiswa tidak ditemukan!'); window.location='dasboard.php';</script>";
exit;
}
    // Simpan hasilnya ke variabel $row
$row = $result->fetch_assoc();
} else {
  echo "<script>alert('ID mahasiswa tidak ditemukan!'); window.location='dasboard.php';</script>";
exit;
}
// --- Proses update  ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nim = $mysqli->real_escape_string($_POST['nim']);
  $nama = $mysqli->real_escape_string($_POST['nama']);
  $jenis_kelamin = $mysqli->real_escape_string($_POST['jenis_kelamin']);


if (empty($nim) || empty($nama) || empty($jenis_kelamin)) {
    echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
  exit;
}
    // update data mahasiswa
$query = "UPDATE mahasiswa 
  SET nim = '$nim', nama = '$nama', jenis_kelamin = '$jenis_kelamin' 
WHERE id = $id";
if ($mysqli->query($query)) {
  echo "<script>alert('Data mahasiswa berhasil diperbarui!'); window.location='dasboard.php';</script>";
exit;
} 
else {
   echo "<script>alert('Gagal memperbarui data: " . $mysqli->error . "');</script>";
}
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4">Update Mahasiswa</h2>

<form method="POST">
<div class="mb-3">
<label for="nim" class="form-label">NIM</label>
<input type="text" class="form-control" id="nim" name="nim" value="<?= $row['nim']; ?>" required>
</div>
<div class="mb-3">
<label for="nama" class="form-label">Nama</label>
<input type="text" class="form-control" id="nama" name="nama" value="<?= $row['nama']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Jenis Kelamin</label><br>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki"

    <?= ($row['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?>>

<label class="form-check-label" for="laki">Laki-laki</label>
 </div>
 <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan"

                    <?= ($row['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?>>
<label class="form-check-label" for="perempuan">Perempuan</label>
 </div>
</div>

<button type="submit" class="btn btn-primary">Update</button>
 <a href="dasboard.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
