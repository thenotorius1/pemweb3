<?php
include 'koneksi.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $nim  = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk   = $_POST['jenis_kelamin'];

   
    if (empty($nim) || empty($nama) || empty($jk)) {
        echo "<script>alert('Semua kolom harus diisi!'); history.back();</script>";
        exit;
    }

    
    $stmt = $mysqli->prepare("INSERT INTO mahasiswa (nim, nama, jenis_kelamin) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nim, $nama, $jk);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data berhasil disimpan!');
                window.location='dasboard.php'; // kembali ke daftar mahasiswa
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . $mysqli->error . "');
                history.back();
              </script>";
    }
    $stmt->close();
}
?>
