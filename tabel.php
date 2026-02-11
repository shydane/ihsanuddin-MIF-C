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
     <style>
        .text-gradient-bw {
            background: linear-gradient(180deg, #c4c4c47d 0%, #202020 100%);
            
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
            
            font-weight: 800;
            display: inline-block;
        }

            .bg-gradient-monochrome {
            background: linear-gradient(180deg, #f8f9fa 0%, #d1d4d7 50%, #adb5bd 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        .bg-gradient-luxury {
            background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728) !important;
            color: #212529 !important; 
            border: none;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .bg-gradient-luxury:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(179, 135, 40, 0.3);
        }

        .bg-gradient-royal {
            background: linear-gradient(135deg, #1a1a1a 0%, #343a40 100%);
            border-left: 5px solid #bf953f; 
        }

    .btn-primary, .btn-danger, .btn-outline-secondary {
        transition: transform 0.3s ease; 
    }

    .btn-primary:hover, .btn-danger:hover, .btn-outline-secondary:hover {
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    </style>
</head>
<body class="bg-gradient-monochrome">
    <div class="container mt-5">
        <h1 class="mb-4 text-gradient-bw">Data pengguna</h1>
        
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
            </tbody>
        </table>
        <div class="mt-3">
            <a href="form.php" class="btn btn-primary bg-gradient-royal">Input Form</a>
            <a href="belajar.php" class="btn btn-primary bg-gradient-royal">Kembali ke Belajar</a>
            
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