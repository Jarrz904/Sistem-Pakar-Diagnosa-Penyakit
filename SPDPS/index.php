<?php
include "koneksi.php";
$gejala = mysqli_query($conn, "SELECT * FROM gejala");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Diagnosa Penyakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Diagnosa Penyakit</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="hasil.php">
                <div class="mb-3">
                    <label class="form-label">Pilih Gejala yang Anda Alami:</label><br>
                    <?php while ($g = mysqli_fetch_assoc($gejala)) : ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="gejala[]" value="<?= $g['id_gejala'] ?>" id="gejala<?= $g['id_gejala'] ?>">
                            <label class="form-check-label" for="gejala<?= $g['id_gejala'] ?>">
                                <?= $g['nama_gejala'] ?>
                            </label>
                        </div>
                    <?php endwhile; ?>
                </div>
                <button type="submit" class="btn btn-success">Diagnosa Sekarang</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
