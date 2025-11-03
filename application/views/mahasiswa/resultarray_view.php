<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh Siti Rahmawati - 2310020122</title>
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

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background-color: #fff;
            color: #000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #000;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #000;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e6e6e6;
        }

        @media (max-width: 768px) {
            table {
                width: 100%;
            }

            th, td {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <h1>Data Mahasiswa oleh Siti Rahmawati - 2310020122</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
    foreach ($resultarray as $row) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['NIM']; ?></td>
        <td><?php echo $row['nama_mhs']; ?></td>
    </tr>
    <?php } ?>
        </tbody>
    </table>

</body>

</html>
