<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Form Input Data Pengguna</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pengguna</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama pengguna" required>
                            </div>


                            <div class="mb-3">
                                <label for="nomor" class="form-label">Nomor HP Pengguna</label>
                                <input type="number" class="form-control" id="nomor" name="nomor" placeholder="Masukkan nomor induk pengguna" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email lengkap" required>
                            </div>

                             <div class="mb-3">
                                <label for="kota" class="form-label">Kota</label>
                                <input type="kota" class="form-control" id="kota" name="kota" placeholder="Masukkan kota asal" required>
                            </div>


                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="d-flex justify-content-between">
                    <div class="mt-3">
                        <a href="belajar.php" class="btn btn-outline-primary">Kembali ke Halaman Belajar</a>
                    </div>
                    <div class="mt-3">
                        <a href="tabel.php" class="btn btn-primary">Ke halaman tabel</a>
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
