<?php
include 'koneksi.php';

// Pastikan parameter ID dikirim
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Query hapus data berdasarkan ID
    $query = "DELETE FROM mahasiswa WHERE id = $id";

    if ($mysqli->query($query)) {
        // Jika berhasil, arahkan kembali ke halaman dashboard
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='dasboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $mysqli->error . "');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Parameter ID tidak ditemukan!');
            window.location='dasboard.php';
          </script>";
}
?>
