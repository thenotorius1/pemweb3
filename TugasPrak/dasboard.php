<?php
include 'koneksi.php';
$result = $mysqli->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Speda - Daftar Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4">
    <h1 class="text-center mb-4">Daftar Mahasiswa</h1>

    <!-- Tombol Tambah -->
<div class="d-flex justify-content-between mb-3">
  <input type="text" id="search" class="form-control w-50" placeholder="Cari mahasiswa...">
  <a href="tambah.php" class="btn btn-primary ms-3">+ Tambah Mahasiswa</a>
</div>

    <!-- Tabel Daftar Mahasiswa -->
  <div class="card shadow-sm">
  <div class="card-body">
 <h5 class="card-title mb-3">Data Mahasiswa</h5>

 <table class="table table-striped" id="daftarMahasiswa">
  <thead class="table-dark">
 <tr>
 <th>No</th>
 <th>NIM</th>
 <th>Nama</th>
 <th>Jenis Kelamin</th>
 <th>Action</th>
 </tr>
 </thead>
 <tbody>
<?php
  // Jika tidak ada data
 if ($result->num_rows == 0) {
  echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data mahasiswa.</td></tr>";
 } else {
$no = 1;
                // Tampilkan data satu per satu
   while ($row = $result->fetch_assoc()) {
                    echo "<tr>
 <td>$no</td>
 <td>{$row['nim']}</td>
<td>{$row['nama']}</td>
 <td>{$row['jenis_kelamin']}</td>
  <td>
   <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-primary'>Update</a>
   <a href='hapus.php?id={$row['id']}' class='btn btn-sm btn-danger' 
     onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a>
 </td>
</tr>";
 $no++;
 }
}
  ?>
 </tbody>
 </table>
      </div>
    </div>
  </div>

  <!-- Script pencarian -->
  <script>
    document.getElementById("search").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll("#daftarMahasiswa tbody tr");

      rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
  </script>
</body>
</html>
