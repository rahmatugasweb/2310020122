<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi (Row) oleh Siti Rahmawati - 2310020122</title>
</head>
<body>
    <h1>Selamat datang di web metode row</h1>
    <hr>
    
    <?php if (isset($row) && is_object($row) && $row != NULL) { ?>
        <?= "Nama Program Studi adalah {$row->nama_prodi} dengan Kode Prodi {$row->kode_prodi}"; ?>
    <?php } else { ?>
        <p style="color: red; font-weight: bold;">⚠️ Data Program Studi dengan ID tersebut tidak ditemukan di database.</p>
    <?php } ?>

</body>
</html>