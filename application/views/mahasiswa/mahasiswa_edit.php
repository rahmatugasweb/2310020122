<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Siti Rahmawati - 2310020122</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #000;
            margin: 0;
            padding: 0;
        }

        h1 {
            background-color: #000;
            color: #fff;
            padding: 20px;
            text-align: center;
            margin: 0 0 30px;
        }

        form {
            width: 90%;
            max-width: 500px;
            margin: auto;
            background-color: #fff;
            border: 1px solid #000;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* Terapkan styling ke input type="text" dan select */
        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #000;
            border-radius: 4px;
            box-sizing: border-box;
            background-color: white; 
            /* Properti appearance: none; tidak dimasukkan di sini, 
               sehingga tanda panah (seperti di gambar) tetap terlihat. */
        }

        input[type="submit"] {
            background-color: #000;
            color: #fff;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #333;
        }

        @media (max-width: 768px) {
            form {
                width: 95%;
                padding: 20px;
            }

            input[type="submit"] {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <h1>Form Edit Mahasiswa oleh Siti Rahmawati - 2310020122</h1>

    <form action="<?php echo site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" value="<?php echo $mahasiswa->NIM ?>" required>

        <label for="nama_mhs">Nama Mahasiswa</label>
        <input type="text" name="nama_mhs" id="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>" required>

        <label for="id_prodi">Program Studi</label> <select name="id_prodi" id="id_prodi" required>
            <option value="">Pilih Program Studi</option>
            <?php foreach ($prodi as $ps) : ?>
                <option value="<?= $ps->id_prodi ?>" 
                    <?= $mahasiswa->id_prodi == $ps->id_prodi ? 'selected' : '' ?>>
                    <?= $ps->nama_prodi ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Perbaharui">
    </form>

</body>

</html>