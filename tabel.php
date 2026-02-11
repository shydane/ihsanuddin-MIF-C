<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Data pengguna</h1>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No Telp</th>
                    <th>Email</th>
                    <th>Kota</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Ahmad Hidayat</td>
                    <td>082223456724</td>
                    <td>ahmad@email.com</td>
                    <td>Jakarta</td>
                </tr>
                <?php 
                if (isset($_SESSION['daftar_pengguna'])) {
                    $no = 2; // Mulai dari nomor setelah data statis
                    foreach ($_SESSION['daftar_pengguna'] as $user) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($user['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['nomor']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['kota']) . "</td>";
                        echo "</tr>";
                    }
                }
                ?>
                <!-- <tr>
                    <td>2</td>
                    <td>Siti Nurhaliza</td>
                    <td>082223456724</td>
                    <td>siti@email.com</td>
                    <td>Bandung</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Budi Santoso</td>
                    <td>082223456724</td>
                    <td>budi@email.com</td>
                    <td>Surabaya</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Rina Wijaya</td>
                    <td>082223456724</td>
                    <td>rina@email.com</td>
                    <td>Semarang</td>
                </tr> -->
            </tbody>
        </table>
        <div class="mt-3">
            <a href="form.php" class="btn btn-primary">Input Form</a>
            <a href="belajar.php" class="btn btn-outline-secondary">Kembali ke Belajar</a>
            
            <form method="POST" action="" class="d-inline">
                <button name="hapus" class="btn btn-danger">Reset Semua Data</button>
            </form>
        </div>
    </div>

    <?php
    if (isset($_POST['hapus'])) {
        session_destroy();
        header("Location: tabel.php");
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>