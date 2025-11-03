<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Studi oleh Siti Rahmawati - 2310020122</title>
    <style>
        /* ... (Gaya CSS yang Anda berikan sebelumnya) ... */
        body { font-family: Arial, sans-serif; background-color: #fff; color: #000; margin: 0; padding: 0; }
        h1 { background-color: #000; color: #fff; padding: 20px; text-align: center; margin: 0 0 30px; }
        form { width: 90%; max-width: 500px; margin: auto; background-color: #fff; border: 1px solid #000; padding: 30px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input[type="text"] { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #000; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #000; color: #fff; border: none; padding: 12px 20px; cursor: pointer; border-radius: 4px; width: 100%; font-size: 16px; }
        input[type="submit"]:hover { background-color: #333; }
        @media (max-width: 768px) { form { width: 95%; padding: 20px; } input[type="submit"] { font-size: 14px; } }
    </style>
</head>
<body>
    <h1>Form Edit Program Studi oleh Siti Rahmawati - 2310020122</h1>
    <form action="<?php echo site_url('prodi/perbaharui/' . $prodi->id_prodi) ?>" method="post">
        <label for="kode_prodi">Kode Program Studi</label>
        <input type="text" name="kode_prodi" id="kode_prodi" value="<?php echo $prodi->kode_prodi ?>" required>
        <label for="nama_prodi">Nama Program Studi</label>
        <input type="text" name="nama_prodi" id="nama_prodi" value="<?php echo $prodi->nama_prodi ?>" required>
        <input type="submit" value="Perbaharui">
    </form>
</body>
</html>