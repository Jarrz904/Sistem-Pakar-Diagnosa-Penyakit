<?php
include "koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Diagnosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Hasil Diagnosa</h4>
        </div>
        <div class="card-body">

<?php
if (isset($_POST['gejala']) && count($_POST['gejala']) > 0) {
    $gejala_terpilih = $_POST['gejala'];
    $list = implode(",", array_map('intval', $gejala_terpilih));

    // ✅ Tampilkan gejala yang dipilih
    echo "<h5 class='text-primary'>Gejala yang dipilih:</h5><ul>";
    foreach ($gejala_terpilih as $id) {
        $g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_gejala FROM gejala WHERE id_gejala=$id"));
        echo "<li>{$g['nama_gejala']}</li>";
    }
    echo "</ul><hr>";

    // ✅ Diagnosa penyakit berdasarkan skor tertinggi
    $query = "SELECT penyakit.*, COUNT(*) as skor 
              FROM aturan 
              JOIN penyakit ON aturan.id_penyakit = penyakit.id_penyakit
              WHERE aturan.id_gejala IN ($list)
              GROUP BY aturan.id_penyakit
              ORDER BY skor DESC LIMIT 1";

    $hasil = mysqli_query($conn, $query);
    $penyakit = mysqli_fetch_assoc($hasil);

    if ($penyakit) {
        echo "<div class='alert alert-success'>";
        echo "<h5>Penyakit Teridentifikasi:</h5>";
        echo "<strong>{$penyakit['nama_penyakit']}</strong><br>";
        echo "<p><strong>Solusi:</strong> {$penyakit['solusi']}</p>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-warning'>Tidak ditemukan penyakit yang cocok.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Silakan pilih gejala terlebih dahulu.</div>";
}
?>

<!-- 🏠 Tombol ke menu utama -->
<a href="index.php" class="btn btn-primary mt-3 ms-2">🏠 Tombol ke menu utama</a>

        </div>
    </div>
</div>
</body>
</html>
