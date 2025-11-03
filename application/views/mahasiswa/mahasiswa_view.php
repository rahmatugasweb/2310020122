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

        .container {
            width: 90%;
            max-width: 1000px;
            margin: auto;
        }

        /* Tombol hitam putih */
        .btn {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            margin: 10px 3px;
            border: 1px solid #000;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary {
            background-color: #000;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #333;
        }

        .btn-danger {
            background-color: #fff;
            color: #000;
        }

        .btn-danger:hover {
            background-color: #000;
            color: #fff;
        }

        /* Tabel hitam putih */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            color: #000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        th,
        td {
            border: 1px solid #000;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #000;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f5f5f5;
        }

        tr:hover {
            background-color: #e0e0e0;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #555;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .btn {
                font-size: 12px;
                padding: 8px 10px;
            }

            th,
            td {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <h1>Data Mahasiswa oleh Siti Rahmawati - 2310020122</h1>

    <div class="container">

        <!-- Tombol Tambah Mahasiswa -->
        <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary">+ Tambah Data</a>
        <a href="<?= site_url('mahasiswa/cetak') ?>" class="btn btn-primary">Cetak</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nama Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($mahasiswa)) {
                    $no = 1;
                    foreach ($mahasiswa as $row) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>{$row->NIM}</td>
                                <td>{$row->nama_mhs}</td>
                                <td>{$row->nama_prodi}</td>
                                <td>
                                    <a href='" . site_url('mahasiswa/edit/' . $row->id_mahasiswa) . "' class='btn btn-primary'>Edit</a>
                                    <a href='#' class='btn btn-danger' onclick='hapusData(" . $row->id_mahasiswa . ", \"" . $row->nama_mhs . "\")'>Hapus</a>
                                </td>
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='4' class='no-data'>Belum ada data mahasiswa.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

    <script>
        // Fungsi konfirmasi hapus menggunakan SweetAlert2 (tema hitam putih)
        function hapusData(id, nama) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data mahasiswa "' + nama + '" akan dihapus permanen!',
                icon: 'warning',
                background: '#fff',
                color: '#000',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#555',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Dihapus!',
                        text: 'Data mahasiswa "' + nama + '" telah dihapus.',
                        icon: 'success',
                        background: '#fff',
                        color: '#000',
                        confirmButtonColor: '#000',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // Arahkan ke URL hapus setelah delay singkat
                    setTimeout(() => {
                        window.location.href = "<?= site_url('mahasiswa/hapus/') ?>" + id;
                    }, 1500);
                }
            });
        }
    </script>

</body>

</html>
