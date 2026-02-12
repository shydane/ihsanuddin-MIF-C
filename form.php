<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .text-gradient-bw {
            background: linear-gradient(180deg, #ebebeb9d 0%, #202020 100%);
            
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
            
            font-weight: 800;
            display: inline-block;
        }

        .text-gradient-ww {
            background: linear-gradient(180deg, #fbfafaa7 0%, #7e7e7ecf 100%);
            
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

    .btn-primary {
        transition: transform 0.3s ease; 
    }

    .btn-primary:hover {
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    </style>
</head>
<body class="bg-gradient-monochrome">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-gradient-luxury text-white">
                        <h3 class="card-title mb-0 text-gradient-bw">Form Input Data Pengguna</h3>
                    </div>
                    <div class="card-body bg-gradient-royal">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nama" class="form-label text-gradient-ww">Nama Pengguna</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama pengguna" required>
                            </div>


                            <div class="mb-3">
                                <label for="nomor" class="form-label text-gradient-ww">Nomor HP Pengguna</label>
                                <input type="number" class="form-control" id="nomor" name="nomor" placeholder="Masukkan nomor induk pengguna" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label text-gradient-ww">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email lengkap" required>
                            </div>

                             <div class="mb-3">
                                <label for="kota" class="form-label text-gradient-ww">Kota</label>
                                <input type="kota" class="form-control" id="kota" name="kota" placeholder="Masukkan kota asal" required>
                            </div>


                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary bg-gradient-royal">Simpan Data</button>
                                <button type="reset" class="btn btn-primary bg-gradient-royal">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="d-flex justify-content-between">
                    <div class="mt-3">
                        <a href="belajar.php" class="btn btn-primary bg-gradient-royal">Kembali ke Halaman Belajar</a>
                    </div>
                    <div class="mt-3">
                        <a href="tabel.php" class="btn btn-primary bg-gradient-royal">Ke halaman tabel</a>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
session_start(); // Memulai memori session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $newData = [
        'nama'  => $_POST['nama'],
        'nomor' => $_POST['nomor'],
        'email' => $_POST['email'],
        'kota'  => $_POST['kota']
    ];

    // Masukkan ke dalam keranjang session
    $_SESSION['daftar_pengguna'][] = $newData;

    // Redirect ke halaman tabel setelah simpan
    header("Location: tabel.php");
    exit();
}
?>

<!-- <?php
// Cek apakah form sudah disubmit
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $nama  = $_POST['nama'];
//     $nomor = $_POST['nomor'];
//     $kota  = $_POST['kota'];
//     $email = $_POST['email'];


//     echo "<h3>Data Pengguna</h3>";
//     echo "Nama : $nama <br>";
//     echo "Nomor : $nomor <br>";
//     echo "Kota asal : $kota <br>";
//     echo "email : $email <br><hr>";
// }
?> -->
